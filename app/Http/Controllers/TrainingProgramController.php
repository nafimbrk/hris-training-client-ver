<?php

namespace App\Http\Controllers;

use App\Models\TrainingProgram;
use Illuminate\Http\Request;
use Inertia\Inertia;
use PDF;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;

class TrainingProgramController extends Controller
{
    public function index(Request $request)
    {
        // ✅ Ambil SEMUA data untuk kalkulasi row number (diurutkan per tahun & tanggal)
    $allData = TrainingProgram::orderBy('training_date', 'asc')
        ->orderBy('training_title', 'asc')
        ->get();

    // ✅ Hitung row number per tahun
    $rowNumberMap = [];
    $yearCounts = [];

        foreach ($allData as $item) {
        $year = date('Y', strtotime($item->training_date));
        $yearCounts[$year] = ($yearCounts[$year] ?? 0) + 1;
        
        $rowNumberMap[$item->id] = [
            'row_number' => $yearCounts[$year],
            'year' => $year
        ];
    }

        // Apply filters
        $query = TrainingProgram::query();

        if ($request->search) {
        $query->where('training_title', 'like', '%' . $request->search . '%');
    }
    if ($request->department && $request->department !== 'all') {
        $query->where('department', $request->department);
    }
    if ($request->location && $request->location !== 'all') {
        $query->where('location', $request->location);
    }
    if ($request->year && $request->year !== 'all') {
        $query->whereYear('training_date', $request->year);
    }

        // Debug logging
        Log::info('Training Program Index', [
            'search' => $request->search,
            'department' => $request->department,
            'year' => $request->year,
        ]);

        $programs = $query->orderBy('training_date', 'asc')
        ->orderBy('training_title', 'asc')
        ->paginate($request->per_page ?? 10)
        ->withQueryString();

    // ✅ Append row_number ke setiap item yang dipaginate
    $programs->getCollection()->transform(function ($program) use ($rowNumberMap) {
        if (isset($rowNumberMap[$program->id])) {
            $program->row_number = $rowNumberMap[$program->id]['row_number'];
        }
        return $program;
    });
        // Get unique departments for filter
        $departments = [
            "Plant",
            "QMR",
            "FA",
            "Engineering",
            "FMD",
            "GA",
            "HRD",
            "COMM & BDV",
            "HSE",
            "IT",
            "POD",
            "PPIC",
            "PSD",
            "QA",
        ];

        $locations = [
    "PJH",
    "PBM"
];

        // Get available years from training dates
        $years = TrainingProgram::selectRaw('YEAR(training_date) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();

        // If no years exist, provide current year as default
        if (empty($years)) {
            $years = [date('Y')];
        }

        return Inertia::render('TrainingProgram', [
            'programs' => $programs,
            'departments' => $departments,
            'years' => $years,
            'locations' => $locations,
            'filters' => [
                'search' => $request->search ?? '',
                'department' => $request->department ?? 'all',
                'location' => $request->location ?? 'all',
                'year' => $request->year ?? 'all',
                'per_page' => $request->per_page ?? 10,
            ],
            'userRole' => auth()->user()->role,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'training_title' => 'required|string',
            'department' => 'required|string',
            'type' => 'required|in:INTERNAL,EKSTERNAL',
            'location' => 'required|string',
            'training_date' => 'required|date',
            'training_status' => 'required|in:P,A,R',
            'training_date_2' => 'nullable|date',
            'training_status_2' => 'nullable|in:P,A,R',
            'training_date_3' => 'nullable|date',
            'training_status_3' => 'nullable|in:P,A,R',
            'training_date_4' => 'nullable|date',
            'training_status_4' => 'nullable|in:P,A,R',
            'training_date_5' => 'nullable|date',
            'training_status_5' => 'nullable|in:P,A,R',
            'evaluation_date' => 'nullable|date',
            'remarks' => 'nullable|string',
            'participants' => 'nullable|array',
        ]);

        TrainingProgram::create($validated);

        return redirect()->back()->with('success', 'Training Program berhasil ditambahkan');
    }

    public function update(Request $request, TrainingProgram $trainingProgram)
    {
        $validated = $request->validate([
            'training_title' => 'required|string',
            'department' => 'required|string',
            'type' => 'required|in:INTERNAL,EKSTERNAL',
            'location' => 'required|string',
            'training_date' => 'required|date',
            'training_status' => 'required|in:P,A,R',
            'training_date_2' => 'nullable|date',
            'training_status_2' => 'nullable|in:P,A,R',
            'training_date_3' => 'nullable|date',
            'training_status_3' => 'nullable|in:P,A,R',
            'training_date_4' => 'nullable|date',
            'training_status_4' => 'nullable|in:P,A,R',
            'training_date_5' => 'nullable|date',
            'training_status_5' => 'nullable|in:P,A,R',
            'evaluation_date' => 'nullable|date',
            'remarks' => 'nullable|string',
            'participants' => 'nullable|array',
        ]);

        $trainingProgram->update($validated);

        return redirect()->back()->with('success', 'Training Program berhasil diperbarui');
    }

    public function destroy(TrainingProgram $trainingProgram)
    {
        $trainingProgram->delete();

        return redirect()->back()->with('success', 'Training Program berhasil dihapus');
    }

    public function exportPDF(Request $request)
    {
        ini_set('memory_limit', '2048M');
        set_time_limit(3000);
        // Get all programs without pagination for PDF export
        $query = TrainingProgram::query();

        // Apply same filters as index
        if ($request->search) {
            $query->where('training_title', 'like', '%' . $request->search . '%');
        }

        if ($request->department && $request->department !== 'all') {
            $query->where('department', $request->department);
        }

        if ($request->location && $request->location !== 'all') {
    $query->where('location', $request->location);
    }

        // Filter by year for export
        if ($request->year && $request->year !== 'all') {
            $query->whereYear('training_date', $request->year);
        }

        // Debug logging
        Log::info('Training Program Export PDF', [
            'search' => $request->search,
            'department' => $request->department,
            'location' => $request->location,
            'year' => $request->year,
        ]);

        $programs = $query->orderBy('id')->orderBy('training_title')->get();

        // ✅ Tambahkan row number per tahun untuk export
$yearCounts = [];
$programs->each(function ($program) use (&$yearCounts) {
    $year = date('Y', strtotime($program->training_date));
    $yearCounts[$year] = ($yearCounts[$year] ?? 0) + 1;
    $program->row_number = $yearCounts[$year];
});

        // Get year from training dates or use current year
        $year = $request->year && $request->year !== 'all'
            ? $request->year
            : ($programs->first() ? date('Y', strtotime($programs->first()->training_date)) : date('Y'));

        $data = [
            'programs' => $programs,
            'year' => $year,
            'date' => date('d F Y'),
            'prepared_by' => 'DWIJ JAYANTI SETYOWATI',
            'approved_by' => 'IRAWAN ERDIYANTO',
        ];

        // Use landscape orientation for training program
        $pdf = PDF::loadView('pdf.training-program', $data)
            ->setPaper('a4', 'landscape');

        return $pdf->download('Training-Program-' . $year . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        ini_set('memory_limit', '2048M');
        set_time_limit(3000);
        $query = TrainingProgram::query();

        // Apply same filters as index
        if ($request->search) {
            $query->where('training_title', 'like', '%' . $request->search . '%');
        }

        if ($request->department && $request->department !== 'all') {
            $query->where('department', $request->department);
        }

        if ($request->location && $request->location !== 'all') {
    $query->where('location', $request->location);
}

        // Filter by year for export
        if ($request->year && $request->year !== 'all') {
            $query->whereYear('training_date', $request->year);
        }

        // Debug logging
        Log::info('Training Program Export Excel', [
            'search' => $request->search,
            'department' => $request->department,
            'location' => $request->location,
            'year' => $request->year,
        ]);

        $programs = $query->orderBy('id')->orderBy('training_title')->get();

        // ✅ Tambahkan row number per tahun untuk export
$yearCounts = [];
$programs->each(function ($program) use (&$yearCounts) {
    $year = date('Y', strtotime($program->training_date));
    $yearCounts[$year] = ($yearCounts[$year] ?? 0) + 1;
    $program->row_number = $yearCounts[$year];
});

        // Get year from training dates or use current year
        $year = $request->year && $request->year !== 'all'
            ? $request->year
            : ($programs->first() ? date('Y', strtotime($programs->first()->training_date)) : date('Y'));

        $filename = 'Training-Program-' . $year . '.xlsx';

        return Excel::download(
            new \App\Exports\TrainingProgramExport(
                $programs,
                $year,
                date('d F Y'),
                'DWIJ JAYANTI SETYOWATI',
                'IRAWAN ERDIYANTO'
            ),
            $filename
        );
    }
}