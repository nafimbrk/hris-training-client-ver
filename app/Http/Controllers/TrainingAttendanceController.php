<?php

namespace App\Http\Controllers;

use App\Models\TrainingAttendance;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Http\JsonResponse;
use PDF;
use Maatwebsite\Excel\Facades\Excel;

class TrainingAttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query = TrainingAttendance::query();

        if ($request->has('search') && $request->search) {
            $query->where('kelompok', 'like', '%' . $request->search . '%')
                ->orWhere('topik', 'like', '%' . $request->search . '%');
        }

        if ($request->year) {
            $query->whereYear('tanggal', $request->year);
        }

        $attendances = $query->orderBy('id', 'desc')->paginate($request->get('per_page', 10))->onEachSide(0)->withQueryString();

        // Get available years from training dates
        $years = TrainingAttendance::selectRaw('YEAR(tanggal) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();

        // If no years exist, provide current year as default
        if (empty($years)) {
            $years = [date('Y')];
        }

        // Daftar jabatan
        $jabatans = [
            'Plant Manager',
            'Assistant',
            'Manager',
            'Staff Doc Controller',
            'Admin',
            'Staff',
            'Process Eng',
            'Design Eng',
            'Supervisor',
            'Mechanical Dev. Adv',
            'Section Head',
            'Tehnisi Electric',
            'Tehnisi Sipil',
            'Tehnisi Mekanikal',
            'Helper',
            'Operator',
            'Project Control',
            'Patrol',
            'Act HSE Spv',
            'Supervisor Screen & Assy',
            'Supervisor Threading',
            'Supervisor WWS & PS',
            'Welder',
            'Operator Loader',
            'Operator Forklift',
            'Supervisor QA',
            'Supervisor QC',
            'QC Inspector',
            'Instrument Controller',
            'Welding Inspector',
            'NDE Inspector',
            'Cleaning Service',
            'Costing',
            'Finance',
            'Facility Care',
            'Driver',
            'Direktur',
            'Product Engineer Adv',
            'Junior Sales Domestic',
            'Advisor',
            'Deputy Dir Com',
            'Senior Support',
            'Support Engineer',
            'Intl Business',
            'Komisaris',
            'Ceo & Presdir',
            'Tehnisi Maintenance',
            'Legal',
            'Messenger',
            'Senior Staff',

        ];

        return Inertia::render('TrainingAttendance', [
            'attendances' => $attendances,
            'years' => $years,
            'jabatans' => $jabatans,
            'filters' => [
                'search' => $request->search,
                'year' => $request->year,
                'per_page' => $request->get('per_page', 10),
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
            'topik' => 'required|string',
            'instruktur' => 'required|string',
            'jabatan' => 'nullable|string',
            'remarks' => 'nullable|string',
            'participants' => 'nullable|array',
        ]);

        TrainingAttendance::create($validated);

        return back()->with('success', 'Training Attendance berhasil ditambahkan');
    }

    public function update(Request $request, TrainingAttendance $trainingAttendance)
    {
        $validated = $request->validate([
            'kelompok' => 'required|string',
            'tempat' => 'required|string',
            'tanggal' => 'required|date',
            'waktu_dari' => 'required|date_format:H:i',
            'waktu_sampai' => 'required|date_format:H:i',
            'topik' => 'required|string',
            'instruktur' => 'required|string',
            'jabatan' => 'nullable|string',
            'remarks' => 'nullable|string',
            'participants' => 'nullable|array',
        ]);

        $trainingAttendance->update($validated);

        return back()->with('success', 'Training Attendance berhasil diperbarui');
    }

    public function destroy(TrainingAttendance $trainingAttendance)
    {
        $trainingAttendance->delete();

        return back()->with('success', 'Training Attendance berhasil dihapus');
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
        // If ID is provided, export single attendance
        if ($id) {
            $attendance = TrainingAttendance::findOrFail($id);

            $data = [
                'group' => $attendance->kelompok,
                'venue' => $attendance->tempat,
                'date' => date('d/m/Y', strtotime($attendance->tanggal)),
                'start_time' => date('H:i', strtotime($attendance->waktu_dari)),
                'end_time' => date('H:i', strtotime($attendance->waktu_sampai)),
                'topic' => $attendance->topik,
                'attendees' => $attendance->participants ?? [],
                'prepared_by' => $attendance->instruktur,
                'remarks' => $attendance->remarks ?? '',
            ];

            $pdf = PDF::loadView('pdf.training-attendance', $data)
                ->setPaper('a4', 'portrait');

            return $pdf->download('Training-Attendance-' . $attendance->id . '-' . date('Y-m-d') . '.pdf');
        }

        // Otherwise export all (for listing purposes)
        $query = TrainingAttendance::query();

        if ($request->search) {
            $query->where('kelompok', 'like', '%' . $request->search . '%')
                ->orWhere('topik', 'like', '%' . $request->search . '%');
        }

        if ($request->year) {
            $query->whereYear('tanggal', $request->year);
        }

        $attendances = $query->orderBy('tanggal', 'desc')->orderBy('kelompok')->get();

        // For multiple attendances, create a summary view
        $data = [
            'attendances' => $attendances,
            'date' => date('d F Y'),
            'user' => auth()->user(),
        ];

        $pdf = PDF::loadView('pdf.training-attendance', $data)
            ->setPaper('a4', 'landscape');

        return $pdf->download('Training-Attendance-List-' . date('Y-m-d') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $query = TrainingAttendance::query();

        if ($request->search) {
            $query->where('kelompok', 'like', '%' . $request->search . '%')
                ->orWhere('topik', 'like', '%' . $request->search . '%');
        }

        if ($request->year) {
            $query->whereYear('tanggal', $request->year);
        }

        $attendances = $query->orderBy('tanggal', 'desc')->orderBy('kelompok')->get();

        $data = [];
        foreach ($attendances as $index => $item) {
            $participants = is_array($item->participants) ? implode(', ', $item->participants) : '';

            $data[] = [
                'No' => $index + 1,
                'Kelompok' => $item->kelompok,
                'Tempat' => $item->tempat,
                'Tanggal' => date('d/m/Y', strtotime($item->tanggal)),
                'Waktu' => date('H:i', strtotime($item->waktu_dari)) . ' - ' . date('H:i', strtotime($item->waktu_sampai)),
                'Topik' => $item->topik,
                'Instruktur' => $item->instruktur,
                'Peserta' => $participants,
                'Remarks' => $item->remarks ?? '-',
            ];
        }

        $filename = 'Training-Attendance-' . date('Y-m-d') . '.xlsx';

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
                'Topik',
                'Instruktur',
                'Peserta',
                'Remarks',
                ];
            }

            public function title(): string
            {
                return 'Training Attendance';
            }
            },
            $filename
        );
    }

    /**
     * Export single attendance to PDF by ID
     */
    public function exportPdfById($id)
    {
        return $this->exportPDF(request(), $id);
    }

    /**
     * Export single attendance to Excel by ID
     */
    public function exportExcelById($id)
    {
        $attendance = TrainingAttendance::findOrFail($id);
        $filename = 'Training-Attendance-' . $attendance->id . '-' . date('Y-m-d') . '.xlsx';
        return Excel::download(new \App\Exports\TrainingAttendanceExport($attendance), $filename);
    }
}