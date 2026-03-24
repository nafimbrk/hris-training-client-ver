<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\TrainingProgramController;
use App\Http\Controllers\TrainingInstructionController;
use App\Http\Controllers\TrainingAttendanceController;
use App\Http\Controllers\TrainingRecordController;
use App\Http\Controllers\KeyPerformanceIndicatorController;
use App\Http\Controllers\TrainingEvaluationController;
use App\Http\Controllers\UploadFileController;
use App\Http\Controllers\UploadDokumentasiController;
use App\Http\Controllers\AuditTrailController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\Auth\PasswordResetLinkController;

Route::get('/about', [AboutUsController::class, 'index'])->name('about');
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return redirect()->route('profile.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile-dashboard', [ProfileController::class, 'profileDashboard'])->name('profile.dashboard');
    Route::get('/profile-edit', [ProfileController::class, 'profileEdit'])->name('profile.edit.page');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Karyawan routes
    Route::get('/karyawan', [KaryawanController::class, 'index'])->name('karyawan.index');
    Route::get('/karyawan/export-excel', [KaryawanController::class, 'exportExcel'])->name('karyawan.export-excel');
    Route::post('/karyawan', [KaryawanController::class, 'store'])->name('karyawan.store');
    Route::post('/karyawan/{karyawan}', [KaryawanController::class, 'update'])->name('karyawan.update');
    Route::delete('/karyawan/{karyawan}', [KaryawanController::class, 'destroy'])->name('karyawan.destroy');

    // Training Program routes
    Route::get('/training-program', [TrainingProgramController::class, 'index'])->name('training-program.index');
    Route::post('/training-program', [TrainingProgramController::class, 'store'])->name('training-program.store');
    Route::post('/training-program/{trainingProgram}', [TrainingProgramController::class, 'update'])->name('training-program.update');
    Route::delete('/training-program/{trainingProgram}', [TrainingProgramController::class, 'destroy'])->name('training-program.destroy');
    Route::get('/training-program/export-pdf', [TrainingProgramController::class, 'exportPDF'])->name('training-program.export-pdf');
    Route::get('/training-program/export-excel', [TrainingProgramController::class, 'exportExcel'])->name('training-program.export-excel');

    // Training Instruction routes
    Route::get('/training-instruction', [TrainingInstructionController::class, 'index'])->name('training-instruction.index');
    Route::post('/training-instruction', [TrainingInstructionController::class, 'store'])->name('training-instruction.store');
    Route::post('/training-instruction/{trainingInstruction}', [TrainingInstructionController::class, 'update'])->name('training-instruction.update');
    Route::delete('/training-instruction/{trainingInstruction}', [TrainingInstructionController::class, 'destroy'])->name('training-instruction.destroy');
    Route::get('/training-instruction/search-karyawan', [TrainingInstructionController::class, 'searchKaryawan'])->name('training-instruction.search-karyawan');
    Route::get('/training-instruction/export-pdf', [TrainingInstructionController::class, 'exportPDF'])->name('training-instruction.export-pdf');
    Route::get('/training-instruction/export-pdf/{id}', [TrainingInstructionController::class, 'exportPdfById'])->name('training-instruction.export-pdf-id');
    Route::get('/training-instruction/export-excel', [TrainingInstructionController::class, 'exportExcel'])->name('training-instruction.export-excel');
    Route::get('/training-instruction/export-excel/{id}', [TrainingInstructionController::class, 'exportExcelById'])->name('training-instruction.export-excel-id');

    // Training Attendance routes
    Route::get('/training-attendance', [TrainingAttendanceController::class, 'index'])->name('training-attendance.index');
    Route::post('/training-attendance', [TrainingAttendanceController::class, 'store'])->name('training-attendance.store');
    Route::post('/training-attendance/{trainingAttendance}', [TrainingAttendanceController::class, 'update'])->name('training-attendance.update');
    Route::delete('/training-attendance/{trainingAttendance}', [TrainingAttendanceController::class, 'destroy'])->name('training-attendance.destroy');
    Route::get('/training-attendance/search-karyawan', [TrainingAttendanceController::class, 'searchKaryawan'])->name('training-attendance.search-karyawan');
    Route::get('/training-attendance/export-pdf', [TrainingAttendanceController::class, 'exportPDF'])->name('training-attendance.export-pdf');
    Route::get('/training-attendance/export-pdf/{id}', [TrainingAttendanceController::class, 'exportPdfById'])->name('training-attendance.export-pdf-id');
    Route::get('/training-attendance/export-excel', [TrainingAttendanceController::class, 'exportExcel'])->name('training-attendance.export-excel');
    Route::get('/training-attendance/export-excel/{id}', [TrainingAttendanceController::class, 'exportExcelById'])->name('training-attendance.export-excel-id');

    // Training Record routes
    Route::get('/training-record', [TrainingRecordController::class, 'index'])->name('training-record.index');
    Route::post('/training-record', [TrainingRecordController::class, 'store'])->name('training-record.store');
    Route::post('/training-record/{trainingRecord}', [TrainingRecordController::class, 'update'])->name('training-record.update');
    Route::delete('/training-record/{trainingRecord}', [TrainingRecordController::class, 'destroy'])->name('training-record.destroy');
    Route::get('/training-record/search-karyawan', [TrainingRecordController::class, 'searchKaryawan'])->name('training-record.search-karyawan');
    Route::get('/training-record/export-pdf', [TrainingRecordController::class, 'exportPDF'])->name('training-record.export-pdf');
    Route::get('/training-record/export-pdf/{id}', [TrainingRecordController::class, 'exportPdfById'])->name('training-record.export-pdf-id');
    Route::get('/training-record/export-excel', [TrainingRecordController::class, 'exportExcel'])->name('training-record.export-excel');
    Route::get('/training-record/export-excel/{id}', [TrainingRecordController::class, 'exportExcelById'])->name('training-record.export-excel-id');
    // Training Record - Detail operations
    Route::post('/training-record/{recordId}/detail/{detailIndex}/update', 
        [App\Http\Controllers\TrainingRecordController::class, 'updateDetail'])
        ->name('training-record.detail.update');
    
    Route::delete('/training-record/{recordId}/detail/{detailIndex}', 
        [App\Http\Controllers\TrainingRecordController::class, 'deleteDetail'])
        ->name('training-record.detail.delete');

    // Key Performance Indicator routes
    Route::get('/key-performance-indicator', [KeyPerformanceIndicatorController::class, 'index'])->name('key-performance-indicator.index');
    Route::post('/key-performance-indicator', [KeyPerformanceIndicatorController::class, 'store'])->name('key-performance-indicator.store');
    Route::post('/key-performance-indicator/{keyPerformanceIndicator}', [KeyPerformanceIndicatorController::class, 'update'])->name('key-performance-indicator.update');
    Route::delete('/key-performance-indicator/{keyPerformanceIndicator}', [KeyPerformanceIndicatorController::class, 'destroy'])->name('key-performance-indicator.destroy');
    Route::get('/key-performance-indicator/export-pdf', [KeyPerformanceIndicatorController::class, 'exportPDF'])->name('key-performance-indicator.export-pdf');
    Route::get('/key-performance-indicator/export-excel', [KeyPerformanceIndicatorController::class, 'exportExcel'])->name('key-performance-indicator.export-excel');

    // Training Evaluation routes
    Route::get('/training-evaluation', [TrainingEvaluationController::class, 'index'])->name('training-evaluation.index');
    Route::post('/training-evaluation', [TrainingEvaluationController::class, 'store'])->name('training-evaluation.store');
    Route::post('/training-evaluation/{trainingEvaluation}', [TrainingEvaluationController::class, 'update'])->name('training-evaluation.update');
    Route::delete('/training-evaluation/{trainingEvaluation}', [TrainingEvaluationController::class, 'destroy'])->name('training-evaluation.destroy');
    Route::get('/training-evaluation/search-karyawan', [TrainingEvaluationController::class, 'searchKaryawan'])->name('training-evaluation.search-karyawan');
    Route::get('/training-evaluation/export-pdf', [TrainingEvaluationController::class, 'exportPDF'])->name('training-evaluation.export-pdf');
    Route::get('/training-evaluation/export-pdf/{id}', [TrainingEvaluationController::class, 'exportPdfById'])->name('training-evaluation.export-pdf-id');
    Route::get('/training-evaluation/export-excel', [TrainingEvaluationController::class, 'exportExcel'])->name('training-evaluation.export-excel');
    Route::get('/training-evaluation/export-excel/{id}', [TrainingEvaluationController::class, 'exportExcelById'])->name('training-evaluation.export-excel-id');

    // Upload File - Per Karyawan (URUTAN FINAL YANG BENAR)

    // 1. Index & Category routes
    Route::get('/upload-file', [UploadFileController::class, 'index'])->name('upload-file.index');
    Route::get('/upload-file/{category}/files', [UploadFileController::class, 'showFiles'])->name('upload-file.files');
    Route::get('/upload-file/{category}', [UploadFileController::class, 'showCategory'])->name('upload-file.category');
    Route::get('/upload-file/{category}/search', [UploadFileController::class, 'searchKaryawan'])->name('upload-file.search');

    // ✅ 2. PINDAHKAN ROUTE DENGAN {id} KE SINI (SEBELUM {category}/{karyawanId})
    Route::get('/upload-file/download/{id}', [UploadFileController::class, 'download'])->name('upload-file.download');
    Route::delete('/upload-file/{id}', [UploadFileController::class, 'destroy'])->name('upload-file.destroy');

    // ✅ 3. Route generic {category}/{karyawanId} TARUH DI BAWAH
    Route::get('/upload-file/{category}/{karyawanId}', [UploadFileController::class, 'showKaryawan'])->name('upload-file.show');
    Route::post('/upload-file/{category}/{karyawanId}', [UploadFileController::class, 'upload'])->name('upload-file.upload');

    // Upload Dokumentasi routes
    Route::get('/upload-dokumentasi', [UploadDokumentasiController::class, 'index'])->name('upload-dokumentasi.index');
    Route::post('/upload-dokumentasi', [UploadDokumentasiController::class, 'store'])->name('upload-dokumentasi.store');
    Route::delete('/upload-dokumentasi/{id}', [UploadDokumentasiController::class, 'destroy'])->name('upload-dokumentasi.destroy');
    Route::get('/upload-dokumentasi/{id}/download', [UploadDokumentasiController::class, 'download'])->name('upload-dokumentasi.download');

    // Audit Trail routes
    Route::get('/audit-trail', [AuditTrailController::class, 'index'])->name('audit-trail.index');
    Route::get('/audit-trail/{auditTrail}', [AuditTrailController::class, 'show'])->name('audit-trail.show');

});

Route::middleware('guest')->group(function () {
    // Forgot Password - Input Nomor WA
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    // Verify OTP - Input 6 digit kode
    // Route::get('verify-otp', function () {
    //     return Inertia::render('Auth/VerifyOTP');
    // })->name('password.verify-otp.page');
    Route::get('verify-otp', function () {
        return Inertia::render('Auth/VerifyOTP', [
            'phone_masked' => session('phone_masked'),
            'status' => session('status'),
        ]);
    })->name('password.verify-otp.page');

    Route::post('verify-otp', [PasswordResetLinkController::class, 'verifyOTP'])
        ->name('password.verify-otp');

    // Resend OTP - Kirim ulang kode
    Route::post('resend-otp', [PasswordResetLinkController::class, 'resendOTP'])
        ->name('password.resend-otp');

    // Back to Phone - Kembali ke input nomor WA
    Route::get('back-to-phone', [PasswordResetLinkController::class, 'backToPhone'])
        ->name('password.back-to-phone');

    // Reset Password - Buat password baru
    Route::get('reset-password', function () {
        return Inertia::render('Auth/ResetPassword');
    })->name('password.reset.page');

    Route::put('reset-password', [PasswordResetLinkController::class, 'resetPassword'])
        ->name('password.reset.submit');
});
require __DIR__ . '/auth.php';