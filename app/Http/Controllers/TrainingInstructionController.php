<?php

namespace App\Http\Controllers;

use App\Models\TrainingInstruction;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Http\JsonResponse;
use PDF;
use Maatwebsite\Excel\Facades\Excel;

class TrainingInstructionController extends Controller
{
    public function index(Request $request)
    {
        $query = TrainingInstruction::query();

        // Search
        if ($request->search) {
            $query->where('judul_pelatihan', 'like', '%' . $request->search . '%')
                ->orWhere('kelompok', 'like', '%' . $request->search . '%');
        }

        // Year filter
        if ($request->year) {
            $query->whereYear('tanggal', $request->year);
        }

        $instructions = $query->orderBy('id', 'desc')->paginate($request->per_page ?? 10)->onEachSide(0)->withQueryString();

        // Get available years from training dates
        $years = TrainingInstruction::selectRaw('YEAR(tanggal) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();

        // If no years exist, provide current year as default
        if (empty($years)) {
            $years = [date('Y')];
        }

        return Inertia::render('TrainingInstruction', [
            'instructions' => $instructions,
            'years' => $years,
            'filters' => [
                'search' => $request->search ?? '',
                'year' => $request->year ?? date('Y'),
                'per_page' => $request->per_page ?? 10,
            ],
            'userRole' => auth()->user()->role,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kelompok' => 'required|string',
            'tempat' => 'required|string',
            'tanggal' => 'required|date',
            'waktu_dari' => 'required|date_format:H:i',
            'waktu_sampai' => 'required|date_format:H:i',
            'judul_pelatihan' => 'required|string',
            'tujuan' => 'required|string',
            'instruktur' => 'required|string',
            'dipersiapkan_oleh' => 'required|string',
            'disetujui_oleh' => 'required|string',
            'participants' => 'nullable|array',
            'equipment' => 'nullable|array',
        ]);

        TrainingInstruction::create($validated);

        return redirect()->back()->with('success', 'Training Instruction berhasil ditambahkan');
    }

    public function update(Request $request, TrainingInstruction $trainingInstruction)
    {
        $validated = $request->validate([
            'kelompok' => 'required|string',
            'tempat' => 'required|string',
            'tanggal' => 'required|date',
            'waktu_dari' => 'required|date_format:H:i',
            'waktu_sampai' => 'required|date_format:H:i',
            'judul_pelatihan' => 'required|string',
            'tujuan' => 'required|string',
            'instruktur' => 'required|string',
            'dipersiapkan_oleh' => 'required|string',
            'disetujui_oleh' => 'required|string',
            'participants' => 'nullable|array',
            'equipment' => 'nullable|array',
        ]);

        $trainingInstruction->update($validated);

        return redirect()->back()->with('success', 'Training Instruction berhasil diperbarui');
    }

    public function destroy(TrainingInstruction $trainingInstruction)
    {
        $trainingInstruction->delete();

        return redirect()->back()->with('success', 'Training Instruction berhasil dihapus');
    }

    /**
     * Search employees for autocomplete
     */
    public function searchKaryawan(Request $request): JsonResponse
    {
        $search = $request->get('q', '');

        $karyawan = Karyawan::query()
            ->where('nama_karyawan', 'like', '%' . $search . '%')
            ->get(['id', 'nik', 'nama_karyawan', 'jabatan', 'department'])
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'nik' => $item->nik,
                    'nama_karyawan' => $item->nama_karyawan,
                    'jabatan' => $item->jabatan,
                    'department' => $item->department,
                ];
            });

        return response()->json($karyawan);
    }

    public function exportPDF(Request $request, $id = null)
    {
        // If ID is provided, export single instruction
        if ($id) {
            $instruction = TrainingInstruction::findOrFail($id);

            $data = [
                'training_title' => $instruction->judul_pelatihan,
                'purpose' => $instruction->tujuan,
                'date' => date('d/m/Y', strtotime($instruction->tanggal)),
                'start_time' => date('H:i', strtotime($instruction->waktu_dari)),
                'end_time' => date('H:i', strtotime($instruction->waktu_sampai)),
                'instructor' => $instruction->instruktur,
                'venue' => $instruction->tempat,
                'participants' => $instruction->participants ?? [],
                'equipment' => $instruction->equipment ?? [],
                'prepared_by' => $instruction->dipersiapkan_oleh ?? '',
                'checked_by' => $instruction->diperiksa_oleh ?? '',
                'approved_by' => $instruction->disetujui_oleh ?? '',
            ];

            $pdf = PDF::loadView('pdf.training-instruction', $data)
                ->setPaper('a4', 'portrait');

            return $pdf->download('Training-Instruction-' . $instruction->id . '-' . date('Y-m-d') . '.pdf');
        }

        // Otherwise export all (for listing purposes)
        $query = TrainingInstruction::query();

        if ($request->search) {
            $query->where('judul_pelatihan', 'like', '%' . $request->search . '%')
                ->orWhere('kelompok', 'like', '%' . $request->search . '%');
        }

        $instructions = $query->orderBy('tanggal', 'desc')->orderBy('judul_pelatihan')->get();

        $data = [
            'instructions' => $instructions,
            'date' => date('d F Y'),
            'user' => auth()->user(),
        ];

        $pdf = PDF::loadView('pdf.training-instruction', $data)
            ->setPaper('a4', 'landscape');

        return $pdf->download('Training-Instruction-List-' . date('Y-m-d') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $query = TrainingInstruction::query();

        if ($request->search) {
            $query->where('judul_pelatihan', 'like', '%' . $request->search . '%')
                ->orWhere('kelompok', 'like', '%' . $request->search . '%');
        }

        $instructions = $query->orderBy('tanggal', 'desc')->orderBy('judul_pelatihan')->get();

        $data = [];
        foreach ($instructions as $index => $item) {
            $participants = is_array($item->participants) ? implode(', ', $item->participants) : '';
            $equipment = is_array($item->equipment) ? implode(', ', $item->equipment) : '';

            $data[] = [
                'No' => $index + 1,
                'Kelompok' => $item->kelompok,
                'Tempat' => $item->tempat,
                'Tanggal' => date('d/m/Y', strtotime($item->tanggal)),
                'Waktu' => date('H:i', strtotime($item->waktu_dari)) . ' - ' . date('H:i', strtotime($item->waktu_sampai)),
                'Judul Pelatihan' => $item->judul_pelatihan,
                'Tujuan' => $item->tujuan,
                'Instruktur' => $item->instruktur,
                'Peserta' => $participants,
                'Peralatan' => $equipment,
                'Dipersiapkan Oleh' => $item->dipersiapkan_oleh,
                'Diperiksa Oleh' => $item->diperiksa_oleh,
                'Disetujui Oleh' => $item->disetujui_oleh,
            ];
        }

        $filename = 'Training-Instruction-' . date('Y-m-d') . '.xlsx';

        return Excel::download(
            new class ($data) implements \Maatwebsite\Excel\Concerns\FromArray, \Maatwebsite\Excel\Concerns\WithHeadings, \Maatwebsite\Excel\Concerns\WithTitle {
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
                'Kelompok',
                'Tempat',
                'Tanggal',
                'Waktu',
                'Judul Pelatihan',
                'Tujuan',
                'Instruktur',
                'Peserta',
                'Peralatan',
                'Dipersiapkan Oleh',
                'Diperiksa Oleh',
                'Disetujui Oleh',
                ];
            }

            public function title(): string
            {
                return 'Training Instruction';
            }
            },
            $filename
        );
    }

    /**
     * Export single instruction to PDF by ID
     */
    public function exportPdfById($id)
    {
        return $this->exportPDF(request(), $id);
    }

    /**
     * Export single instruction to Excel by ID
     */
    public function exportExcelById($id)
    {
        $instruction = TrainingInstruction::findOrFail($id);
        $filename = 'Training-Instruction-' . $instruction->id . '-' . date('Y-m-d') . '.xlsx';
        return Excel::download(new \App\Exports\TrainingInstructionExport($instruction), $filename);
    }
}