<?php
// app/Http/Controllers/UploadFileController.php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\UploadFile; // atau KaryawanUploadFile jika pakai tabel baru
use App\Models\AuditTrail;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class UploadFileController extends Controller
{
    // Kategori yang tersedia
    protected $categories = [
        'training_program' => 'Training Program',
        'training_evaluation' => 'Training Evaluation',
        'training_attendance' => 'Training Attendance',
        'training_record' => 'Training Record',
        'training_instruction' => 'Training Instruction',
    ];

    /**
     * STEP 1: Halaman utama - pilih kategori
     */
    public function index()
    {
        return Inertia::render('UploadFile/Index', [
            'categories' => $this->categories,
        ]);
    }

    /**
     * STEP 2: Tampil list karyawan dalam kategori tertentu
     */
    public function showCategory($category)
    {
        // Validasi kategori
        if (!isset($this->categories[$category])) {
            abort(404, 'Kategori tidak valid');
        }

        return Inertia::render('UploadFile/Category', [
            'category' => $category,
            'categoryName' => $this->categories[$category],
        ]);
    }


    /**
     * API: Search dan filter karyawan
     */
    public function searchKaryawan(Request $request, $category)
    {
        if (!isset($this->categories[$category])) {
            return response()->json(['error' => 'Kategori tidak valid'], 404);
        }

        $query = Karyawan::query();

        // ✅ SESUAIKAN DENGAN KOLOM DATABASE KAMU (dari JSON output):
        // nama_karyawan, nik, lok (untuk PJH/PBM)

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_karyawan', 'LIKE', "%{$search}%")  // ← kolom nama
                    ->orWhere('nik', 'LIKE', "%{$search}%");          // ← kolom NIP
            });
        }

        if ($request->has('type') && $request->type) {
            // ✅ 'lok' adalah kolom untuk PJH/PBM (dari JSON kamu)
            $query->where('lok', $request->type);
        }

        // ✅ Order by nama_karyawan
        $karyawans = $query->orderBy('nama_karyawan')->paginate(10);

        // ✅ Return JSON (ini API endpoint)
        return response()->json($karyawans);
    }

    
    public function showKaryawan($category, $karyawanId, Request $request)
{
    $karyawan = Karyawan::findOrFail($karyawanId);
    
    $search = $request->query('search', '');
    $perPage = $request->query('per_page', 10);
    $perPage = in_array($perPage, [10, 25, 50, 100]) ? (int) $perPage : 10;
    
    $query = UploadFile::where('karyawan_id', $karyawanId)
        ->where('category', $category);
    
    if ($search) {
        $query->where('nama_file', 'LIKE', "%{$search}%");
    }
    
    $existingFiles = $query->orderBy('created_at', 'desc')
        ->paginate($perPage)
        ->withQueryString();  // ← ✅ PENTING: agar pagination links bawa search & per_page
    
    $existingCount = UploadFile::where('karyawan_id', $karyawanId)
        ->where('category', $category)
        ->count();

    return Inertia::render('UploadFile/Upload', [
        'karyawan' => $karyawan,
        'category' => $category,
        'categoryName' => $this->categories[$category],
        'existingFiles' => $existingFiles,
        'existingCount' => $existingCount,
        // ← ✅ Kirim filters ke Vue agar init value benar
        'filters' => [
            'search' => $search,
            'per_page' => $perPage
        ]
    ]);
}

    /**
     * PROSES: Upload file
     */
    public function upload(Request $request, $category, $karyawanId)
{
    $request->validate([
        'files' => 'required|array',
        'files.*' => 'file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png', 
    ]);

    $karyawan = Karyawan::findOrFail($karyawanId);
    $uploadedFiles = [];

    foreach ($request->file('files') as $file) {
        $filename = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs(
            "uploads/{$category}/{$karyawan->nik}",
            $filename,
            'public'
        );

        $uploadFile = UploadFile::create([
            'karyawan_id' => $karyawan->id,
            'category' => $category,
            'nama_file' => $file->getClientOriginalName(),  // ← Nama asli
            'file_path' => $path,
            'file_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize() / 1024, // KB
            'keterangan' => $request->keterangan ?? null,
        ]);

        // 2. ✅ AUDIT TRAIL: Format sesuai struktur model AuditTrail kamu
            AuditTrail::create([
                'user_id'      => Auth::id(),
                'action'       => 'created', // ← Harus 'created' agar badge hijau di Vue
                'model_type'   => UploadFile::class, // ← FQCN: 'App\Models\UploadFile'
                'model_id'     => $uploadFile->id,
                'old_values'   => null, // Created tidak punya old values
                'new_values'   => [
                    'id' => $uploadFile->id,
                    'nama_file' => $uploadFile->nama_file,
                    'category' => $uploadFile->category,
                    'file_size' => $uploadFile->file_size,
                    'file_type' => $uploadFile->file_type,
                    'karyawan_id' => $uploadFile->karyawan_id,
                ],
                'description'  => "Upload file '{$uploadFile->nama_file}' untuk karyawan {$karyawan->nama_karyawan} ({$karyawan->nik})",
                'ip_address'   => $request->ip(),
                'user_agent'   => $request->userAgent(),
            ]);

        $uploadedFiles[] = $uploadFile;
    }

    // Return redirect dengan filters
    return redirect()->back()->with(
        'success',
        '✅ ' . count($uploadedFiles) . ' file berhasil diupload'
    );
}

    /**
     * Hapus file
     */
    public function destroy($id)
    {
        $uploadFile = UploadFile::findOrFail($id);

        // Simpan data penting sebelum dihapus untuk log
        $fileName = $uploadFile->nama_file;
        $category = $uploadFile->category;
        $karyawan = $uploadFile->karyawan; // Relasi harus ada di model UploadFile

        \Storage::disk('public')->delete($uploadFile->file_path);
        $uploadFile->delete();

        // ✅ AUDIT TRAIL: Catat aktivitas delete
        AuditTrail::create([
            'user_id'      => Auth::id(),
            'action'       => 'deleted', // ← Harus 'deleted' agar badge merah di Vue
            'model_type'   => UploadFile::class,
            'model_id'     => $id, // ID record yang sudah dihapus
            'old_values'   => [
                'id' => $id,
                'nama_file' => $fileName,
                'category' => $category,
                'karyawan_id' => $uploadFile->karyawan_id,
            ],
            'new_values'   => null, // Deleted tidak punya new values
            'description'  => "Menghapus file '{$fileName}' (Kategori: {$category})",
            'ip_address'   => request()->ip(),
            'user_agent'   => request()->userAgent(),
        ]);

        return redirect()->back()->with('success', '🗑️ File berhasil dihapus');
    }

    /**
     * Download file
     */
    public function download($id)
    {
        $uploadFile = UploadFile::findOrFail($id);
        return \Storage::disk('public')->download($uploadFile->file_path, $uploadFile->nama_file);
    }

    /**
 * Tampilkan daftar semua file dalam kategori tertentu
 */
public function showFiles($category, Request $request)  // ← Tambah Request parameter
{
    if (!isset($this->categories[$category])) {
        abort(404, 'Kategori tidak valid');
    }

    // Query dasar
    $query = UploadFile::with('karyawan')
        ->where('category', $category);

    // ✅ Handle search parameter dari Vue
    if ($request->has('search') && $request->search) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            // Search by nama file ATAU nama karyawan ATAU NIK
            $q->where('nama_file', 'LIKE', "%{$search}%")
              ->orWhereHas('karyawan', function($k) use ($search) {
                  $k->where('nama_karyawan', 'LIKE', "%{$search}%")
                    ->orWhere('nik', 'LIKE', "%{$search}%");
              });
        });
    }

    // ✅ Handle per_page (validasi agar tidak arbitrary)
    $perPage = $request->get('per_page', 10);
    $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 20;

    $files = $query->orderBy('created_at', 'desc')->paginate($perPage);

    return Inertia::render('UploadFile/Files', [
        'category' => $category,
        'categoryName' => $this->categories[$category],
        'files' => $files,  // ← Data sudah terfilter search
    ]);
}
}
