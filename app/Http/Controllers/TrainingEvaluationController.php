<?php

namespace App\Http\Controllers;

use App\Models\TrainingEvaluation;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Http\JsonResponse;
use PDF;
use Maatwebsite\Excel\Facades\Excel;

class TrainingEvaluationController extends Controller
{
    public function index(Request $request)
    {
        $query = TrainingEvaluation::query();

        $query->with('peserta:id,nik,lok,department,jabatan');

        // Search
        // Search - HANYA untuk nama_peserta
        if ($request->has('search') && $request->search) {
            $query->where('nama_peserta', 'like', '%' . $request->search . '%');
        }

        // ✅ Branch filter (PJH/PBM) - via peserta_nik → karyawan.lok
        if ($request->filled('branch')) {
            $branch = $request->branch;
            $query->whereHas('peserta', function ($q) use ($branch) {
                $q->where('lok', $branch);
            });
        }

        // ✅ Filter by Year (ekstrak dari kolom tanggal)
        if ($request->filled('year') && $request->year !== 'all') {
            $query->whereYear('tanggal', $request->year);
        }

        $evaluations = $query->orderBy('id', 'desc')
            ->paginate($request->get('per_page', 10))->withQueryString();

        // Format data untuk menampilkan nilai rata-rata dan konversi
        $evaluations->getCollection()->transform(function ($item) {
            // Hitung rata-rata before training
            if (isset($item->before_training)) {
                $beforeValues = array_slice($item->before_training, 0, 5);
                $beforeSum = array_sum(array_column($beforeValues, 'nilai'));
                $beforeCount = count(array_filter($beforeValues, fn($v) => $v['nilai'] > 0));
                $item->before_average = $beforeCount > 0 ? round($beforeSum / $beforeCount, 2) : 0;
                $item->before_conversion = $this->calculateConversion($item->before_average);
            }

            // Hitung rata-rata after training
            if (isset($item->after_training)) {
                $afterValues = array_slice($item->after_training, 0, 5);
                $afterSum = array_sum(array_column($afterValues, 'nilai'));
                $afterCount = count(array_filter($afterValues, fn($v) => $v['nilai'] > 0));
                $item->after_average = $afterCount > 0 ? round($afterSum / $afterCount, 2) : 0;
                $item->after_conversion = $this->calculateConversion($item->after_average);
            }

            return $item;
        });

        // ✅ Generate dynamic years list dari kolom tanggal (BARU)
        // ✅ Generate dynamic years list dari kolom tanggal
        $years = TrainingEvaluation::selectRaw('YEAR(tanggal) as year')
            ->whereNotNull('tanggal')
            ->where('tanggal', '!=', '0000-00-00') // ✅ Filter tanggal invalid
            ->distinct()
            ->pluck('year')
            ->map(fn($y) => (string) $y) // ✅ Pastikan format string
            ->toArray();

        // ✅ Tambah tahun sekarang HANYA jika belum ada di database
        $currentYear = date('Y');
        if (!in_array($currentYear, $years)) {
            $years[] = $currentYear;
        }

        // ✅ Hapus duplikat lagi (safety net) & urutkan
        $years = collect($years)
            ->unique()
            ->sortDesc()
            ->values()
            ->toArray();

        return Inertia::render('TrainingEvaluation', [
            'evaluations' => $evaluations,
            'years' => $years,
            'filters' => [
                'search' => $request->search,
                'per_page' => $request->get('per_page', 10),
                'branch' => $request->branch, // ✅ Tambahkan branch ke filters
                'year' => $request->year ?? 'all',
            ],
            'userRole' => auth()->user()->role,
        ]);
    }


    public function store(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'judul_pelatihan' => 'required|string',
            'nama_penilai' => 'required|string',
            'penilai_nik' => 'nullable|string',
            'departemen' => 'required|string',
            'jabatan' => 'required|string',
            'before_training' => 'nullable|array',
            'after_training' => 'nullable|array',
            'komentar' => 'nullable|string',
            'training_ulang' => 'required|string',
            'nama_peserta' => 'nullable|string',
            'peserta_nik' => 'nullable|string',
            'departemen_peserta' => 'nullable|string',
            'seksi_peserta' => 'nullable|string',
            'jabatan_peserta' => 'nullable|string',
            'tanggal' => 'required|date',
        ]);


        // Hitung dan update nilai rata-rata dan konversi sebelum simpan
        $beforeTraining = $validated['before_training'] ?? [];
        $afterTraining = $validated['after_training'] ?? [];

        // Hitung rata-rata before
        $beforeValues = array_slice($beforeTraining, 0, 5);
        $beforeSum = array_sum(array_column($beforeValues, 'nilai'));
        $beforeCount = count(array_filter($beforeValues, fn($v) => $v['nilai'] > 0));
        $beforeAverage = $beforeCount > 0 ? round($beforeSum / $beforeCount, 2) : 0;
        $beforeConversion = $this->calculateConversion($beforeAverage);

        // Hitung rata-rata after
        $afterValues = array_slice($afterTraining, 0, 5);
        $afterSum = array_sum(array_column($afterValues, 'nilai'));
        $afterCount = count(array_filter($afterValues, fn($v) => $v['nilai'] > 0));
        $afterAverage = $afterCount > 0 ? round($afterSum / $afterCount, 2) : 0;
        $afterConversion = $this->calculateConversion($afterAverage);

        // Update array dengan nilai rata-rata dan konversi
        if (count($beforeTraining) >= 7) {
            $beforeTraining[5]['nilai'] = $beforeAverage;
            $beforeTraining[6]['nilai'] = $beforeConversion;
        }

        if (count($afterTraining) >= 7) {
            $afterTraining[5]['nilai'] = $afterAverage;
            $afterTraining[6]['nilai'] = $afterConversion;
        }

        $validated['before_training'] = $beforeTraining;
        $validated['after_training'] = $afterTraining;

        TrainingEvaluation::create($validated);

        return back()->with('success', 'Training Evaluation berhasil ditambahkan');
    }

    public function update(Request $request, TrainingEvaluation $trainingEvaluation)
    {
        $validated = $request->validate([
            'judul_pelatihan' => 'required|string',
            'nama_penilai' => 'required|string',
            'penilai_nik' => 'nullable|string',
            'departemen' => 'required|string',
            'jabatan' => 'required|string',
            'tanggal' => 'required|date', // ✅ TAMBAHKAN VALIDASI TANGGAL
            'before_training' => 'nullable|array',
            'after_training' => 'nullable|array',
            'komentar' => 'nullable|string',
            'training_ulang' => 'required|string',
            'nama_peserta' => 'nullable|string',
            'peserta_nik' => 'nullable|string',
            'departemen_peserta' => 'nullable|string',
            'seksi_peserta' => 'nullable|string',
            'jabatan_peserta' => 'nullable|string',
        ]);

        // Hitung dan update nilai rata-rata dan konversi sebelum update
        $beforeTraining = $validated['before_training'] ?? [];
        $afterTraining = $validated['after_training'] ?? [];

        // Hitung rata-rata before
        $beforeValues = array_slice($beforeTraining, 0, 5);
        $beforeSum = array_sum(array_column($beforeValues, 'nilai'));
        $beforeCount = count(array_filter($beforeValues, fn($v) => $v['nilai'] > 0));
        $beforeAverage = $beforeCount > 0 ? round($beforeSum / $beforeCount, 2) : 0;
        $beforeConversion = $this->calculateConversion($beforeAverage);

        // Hitung rata-rata after
        $afterValues = array_slice($afterTraining, 0, 5);
        $afterSum = array_sum(array_column($afterValues, 'nilai'));
        $afterCount = count(array_filter($afterValues, fn($v) => $v['nilai'] > 0));
        $afterAverage = $afterCount > 0 ? round($afterSum / $afterCount, 2) : 0;
        $afterConversion = $this->calculateConversion($afterAverage);

        // Update array dengan nilai rata-rata dan konversi
        if (count($beforeTraining) >= 7) {
            $beforeTraining[5]['nilai'] = $beforeAverage;
            $beforeTraining[6]['nilai'] = $beforeConversion;
        }

        if (count($afterTraining) >= 7) {
            $afterTraining[5]['nilai'] = $afterAverage;
            $afterTraining[6]['nilai'] = $afterConversion;
        }

        $validated['before_training'] = $beforeTraining;
        $validated['after_training'] = $afterTraining;

        $trainingEvaluation->update($validated); // ✅ 'tanggal' akan ikut terupdate karena sudah di $validated

        return back()->with('success', 'Training Evaluation berhasil diperbarui');
    }

    public function destroy(TrainingEvaluation $trainingEvaluation)
    {
        $trainingEvaluation->delete();

        return back()->with('success', 'Training Evaluation berhasil dihapus');
    }

    // Helper function untuk menghitung konversi nilai
    private function calculateConversion($average)
    {
        if ($average >= 3.67)
            return 'A';
        else if ($average >= 3.33)
            return 'A-';
        else if ($average >= 3.00)
            return 'B+';
        else if ($average >= 2.67)
            return 'B';
        else if ($average >= 2.33)
            return 'B-';
        else if ($average >= 2.00)
            return 'C+';
        else if ($average >= 1.67)
            return 'C';
        else if ($average >= 1.33)
            return 'C-';
        else if ($average >= 1.00)
            return 'D+';
        else if ($average >= 0.67)
            return 'D';
        else
            return 'E';
    }

    /**
     * Search employees for autocomplete (evaluator and participant)
     */
    public function searchKaryawan(Request $request): JsonResponse
    {
        $search = $request->get('q', '');

        $karyawan = Karyawan::query()
            ->where('nama_karyawan', 'like', '%' . $search . '%')
            ->get(['id', 'nik', 'nama_karyawan', 'jabatan', 'department', 'seksi'])
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'nik' => $item->nik,
                    'nama_karyawan' => $item->nama_karyawan,
                    'jabatan' => $item->jabatan,
                    'department' => $item->department,
                    'seksi' => $item->seksi,
                ];
            });

        return response()->json($karyawan);
    }

    public function exportPDF(Request $request, $id = null)
    {

        ini_set('memory_limit', '2048M');
        // If ID is provided, export single evaluation
        if ($id) {
    $evaluation = TrainingEvaluation::with('peserta:id,nik,lok')->findOrFail($id);

            // Calculate averages
            $beforeAverage = '';
            $beforeConversion = '';
            $afterAverage = '';
            $afterConversion = '';

            if (isset($evaluation->before_training)) {
                $beforeValues = array_slice($evaluation->before_training, 0, 5);
                $beforeSum = array_sum(array_column($beforeValues, 'nilai'));
                $beforeCount = count(array_filter($beforeValues, fn($v) => $v['nilai'] > 0));
                $beforeAverage = $beforeCount > 0 ? number_format($beforeSum / $beforeCount, 2) : '0.00';
                $beforeConversion = $this->calculateConversion($beforeSum / max($beforeCount, 1));
            }

            if (isset($evaluation->after_training)) {
                $afterValues = array_slice($evaluation->after_training, 0, 5);
                $afterSum = array_sum(array_column($afterValues, 'nilai'));
                $afterCount = count(array_filter($afterValues, fn($v) => $v['nilai'] > 0));
                $afterAverage = $afterCount > 0 ? number_format($afterSum / $afterCount, 2) : '0.00';
                $afterConversion = $this->calculateConversion($afterSum / max($afterCount, 1));
            }

            $data = [
                'trainee_name' => $evaluation->nama_peserta ?? $evaluation->nama_penilai,
                'position' => $evaluation->jabatan_peserta ?? $evaluation->jabatan,
                'department' => $evaluation->departemen_peserta ?? $evaluation->departemen,
                'section' => $evaluation->seksi_peserta ?? $evaluation->seksi,
                'evaluation_date' => date('d/m/Y'),
                'training_title' => $evaluation->judul_pelatihan,
                'evaluator_name' => $evaluation->nama_penilai,
                'evaluator_department' => $evaluation->departemen,
                'evaluator_position' => $evaluation->jabatan,
                'before_questions' => $evaluation->before_training ? array_slice($evaluation->before_training, 0, 5) : [],
                'before_average' => $beforeAverage,
                'before_conversion' => $beforeConversion,
                'after_questions' => $evaluation->after_training ? array_slice($evaluation->after_training, 0, 5) : [],
                'after_average' => $afterAverage,
                'after_conversion' => $afterConversion,
                'need_retraining' => $evaluation->training_ulang,
                'notes' => $evaluation->komentar ?? '',
                'evaluator' => $evaluation->nama_penilai,
                'checked_by' => '',
                'location' => $evaluation->peserta?->lok ?? '-',
            ];

            $pdf = PDF::loadView('pdf.training-evaluation', $data)
                ->setPaper('a4', 'portrait');

            return $pdf->download('Training-Evaluation-' . $evaluation->id . '-' . date('Y-m-d') . '.pdf');
        }

        // Otherwise export all (for listing purposes)
        $query = TrainingEvaluation::query();

        if ($request->search) {
            $query->where('nama_peserta', 'like', '%' . $request->search . '%');
        }

        if ($request->year && $request->year !== 'all') {
            $query->whereYear('tanggal', $request->year); // ✅ Pakai whereYear
        }

        $evaluations = $query->orderBy('judul_pelatihan')->orderBy('nama_penilai')->get();

        $data = [
            'evaluations' => $evaluations,
            'date' => date('d F Y'),
            'user' => auth()->user(),
        ];

        $pdf = PDF::loadView('pdf.training-evaluation', $data)
            ->setPaper('a4', 'landscape');

        return $pdf->download('Training-Evaluation-List-' . date('Y-m-d') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $query = TrainingEvaluation::query();

        if ($request->search) {
            $query->where('nama_peserta', 'like', '%' . $request->search . '%');
        }

        if ($request->year && $request->year !== 'all') {
            $query->whereYear('tanggal', $request->year); // ✅ Pakai whereYear
        }

        $evaluations = $query->orderBy('id', 'desc')->orderBy('nama_penilai')->get();

        $data = [];
        foreach ($evaluations as $index => $item) {
            $beforeAvg = isset($item->before_training) && isset($item->before_training[5]) ? $item->before_training[5]['nilai'] : 0;
            $beforeConv = isset($item->before_training) && isset($item->before_training[6]) ? $item->before_training[6]['nilai'] : '-';
            $afterAvg = isset($item->after_training) && isset($item->after_training[5]) ? $item->after_training[5]['nilai'] : 0;
            $afterConv = isset($item->after_training) && isset($item->after_training[6]) ? $item->after_training[6]['nilai'] : '-';

            $data[] = [
                'No' => $index + 1,
                'Judul Pelatihan' => $item->judul_pelatihan,
                'Nama Penilai' => $item->nama_penilai,
                'NIK Penilai' => $item->penilai_nik ?? '-',
                'Departemen' => $item->departemen,
                'Jabatan' => $item->jabatan,
                'Rata-rata Before' => $beforeAvg,
                'Konversi Before' => $beforeConv,
                'Rata-rata After' => $afterAvg,
                'Konversi After' => $afterConv,
                'Komentar' => $item->komentar ?? '-',
                'Training Ulang' => $item->training_ulang,
                'Nama Peserta' => $item->nama_peserta ?? '-',
                'Departemen Peserta' => $item->departemen_peserta ?? '-',
                'Jabatan Peserta' => $item->jabatan_peserta ?? '-',
            ];
        }

        $filename = 'Training-Evaluation-' . date('Y-m-d') . '.xlsx';

        return Excel::download(
            new class($data) implements \Maatwebsite\Excel\Concerns\FromArray, \Maatwebsite\Excel\Concerns\WithHeadings, \Maatwebsite\Excel\Concerns\WithTitle {
                private $data;

                public function __construct($data)
                {
                    $this->data = $data;
                }

                public function array(): array
                {
                    return $this->data;
                }

                public function headings(): array
                {
                    return [
                        'No',
                        'Judul Pelatihan',
                        'Nama Penilai',
                        'NIK Penilai',
                        'Departemen',
                        'Jabatan',
                        'Rata-rata Before',
                        'Konversi Before',
                        'Rata-rata After',
                        'Konversi After',
                        'Komentar',
                        'Training Ulang',
                        'Nama Peserta',
                        'Departemen Peserta',
                        'Jabatan Peserta',
                    ];
                }

                public function title(): string
                {
                    return 'Training Evaluation';
                }
            },
            $filename
        );
    }

    /**
     * Export single evaluation to PDF by ID
     */
    public function exportPdfById($id)
    {
        return $this->exportPDF(request(), $id);
    }

    /**
     * Export single evaluation to Excel by ID
     */
    public function exportExcelById($id)
    {
    $evaluation = TrainingEvaluation::with('peserta:id,nik,lok')->findOrFail($id);
        $filename = 'Training-Evaluation-' . $evaluation->id . '-' . date('Y-m-d') . '.xlsx';
        return Excel::download(new \App\Exports\TrainingEvaluationExport($evaluation), $filename);
    }
}
