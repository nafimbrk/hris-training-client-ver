<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Exports\KaryawanExport;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;

class KaryawanController extends Controller
{
    public function index(Request $request)
    {
        $query = Karyawan::query();

        // Search
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_karyawan', 'like', '%' . $request->search . '%')
                    ->orWhere('nik', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by department
        if ($request->department && $request->department !== 'all') {
            $query->where('department', $request->department);
        }

        // Filter by lokasi
        if ($request->lok && $request->lok !== 'all') {
            $query->where('lok', $request->lok);
        }

        $karyawan = $query->paginate($request->per_page ?? 10)->withQueryString();

        // Daftar department statis sesuai permintaan
        $departments = [
            "Direksi (SEK)",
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

        // Daftar seksi
        $sekis = [
            "Direksi",
            "Plant",
            "QMR",
            "Finance",
            "Costing",
            "Engineering",
            "FMD",
            "Elektrik",
            "Facility",
            "Facility SDG",
            "Mekanik",
            "Sekretariat",
            "HRD",
            "COMM & BDV",
            "HSE",
            "IT",
            "Assembly Pipe Process",
            "Perforated Pipe",
            "Machining & Acessories",
            "Premium Screen",
            "Threading Process",
            "Welding",
            "Wire Wrap Screen",
            "PPIC",
            "Inventory",
            "PPC",
            "Handling",
            "Procurement",
            "Shipping",
            "QC",
            "Office",
            "Sales Domestic",
            "Sales International",
            "Security",
            "Transportation",
            "Mng Respresentative",
        ];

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

        // Daftar lok
        $lokasis = [
            'PBM',
            'PJH',

        ];

        // Daftar manajer
        $managers = [
            'Nofendra Kahar',
            'Tohap Sirait',
            'Gindo Leonard Manahan Simanjuntak',
            'Christianto',
            'Muh. Afandi',
            'Harjono Leonart Siahaan',
            'Paul Iman Parasi Pandjaitan',
            'Meinur Sitanggang',
            'Alvian Sumantri',
            'Listianingsih',
            'Alexandra ST',
            'Agustinus Gandung Wisnu S',
            'Roy Salmansyah Putra',
            'Sri Risti Eko Sasongko',
            'Sudarmawan',
            'Irawan Firdiyanto',
        ];



        return Inertia::render('Karyawan', [
            'karyawan' => $karyawan,
            'departments' => $departments,
            'sekis' => $sekis,
            'jabatans' => $jabatans,
            'lokasis' => $lokasis,
            'managers' => $managers,
            'filters' => [
                'search' => $request->search ?? '',
                'department' => $request->department ?? 'all',
                'lok' => $request->lok ?? 'all',
                'per_page' => $request->per_page ?? 10,
            ],
            'userRole' => auth()->user()->role,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => 'required|unique:karyawan,nik',
            'nama_karyawan' => 'required|string',
            'department' => 'required|string',
            'seksi' => 'required|string',
            'jabatan' => 'required|string',
            'lok' => 'required|string',
            'manager' => 'required|string',
        ]);

        Karyawan::create($validated);

        return redirect()->back()->with('success', 'Karyawan berhasil ditambahkan');
    }

    public function update(Request $request, Karyawan $karyawan)
    {
        $validated = $request->validate([
            'nik' => 'required|unique:karyawan,nik,' . $karyawan->id,
            'nama_karyawan' => 'required|string',
            'department' => 'required|string',
            'seksi' => 'required|string',
            'jabatan' => 'required|string',
            'lok' => 'required|string',
            'manager' => 'required|string',
        ]);

        $karyawan->update($validated);

        return redirect()->back()->with('success', 'Karyawan berhasil diperbarui');
    }

    public function destroy(Karyawan $karyawan)
    {
        $karyawan->delete();

        return redirect()->back()->with('success', 'Karyawan berhasil dihapus');
    }

    public function exportExcel(Request $request)
    {
        $query = Karyawan::query();

        // Apply same filters as index
        if ($request->search) {
            $query->where('nama_karyawan', 'like', '%' . $request->search . '%')
                ->orWhere('nik', 'like', '%' . $request->search . '%');
        }

        if ($request->department && $request->department !== 'all') {
            $query->where('department', $request->department);
        }

        if ($request->lok && $request->lok !== 'all') {
            $query->where('lok', $request->lok);
        }

        $karyawan = $query->get();

        $data = [];
        foreach ($karyawan as $index => $item) {
            $data[] = [
                'No' => $index + 1,
                'NIK' => $item->nik,
                'Nama Karyawan' => $item->nama_karyawan,
                'Department' => $item->department,
                'Seksi' => $item->seksi,
                'Jabatan' => $item->jabatan,
                'Lok' => $item->lok,
                'Manager' => $item->manager,
            ];
        }

        $filename = 'Karyawan-' . date('Y-m-d-H-i-s') . '.xlsx';

        return Excel::download(
            new KaryawanExport($data),
            $filename
        );
    }
}
