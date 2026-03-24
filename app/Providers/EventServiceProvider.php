<?php

namespace App\Providers;

use App\Models\Karyawan;
use App\Models\KeyPerformanceIndicator;
use App\Models\TrainingAttendance;
use App\Models\TrainingEvaluation;
use App\Models\TrainingInstruction;
use App\Models\TrainingProgram;
use App\Models\TrainingRecord;
use App\Models\UploadDokumentasi;
use App\Models\UploadFile;
use App\Observers\KeyPerformanceIndicatorObserver;
use App\Observers\KaryawanObserver;
use App\Observers\TrainingAttendanceObserver;
use App\Observers\TrainingEvaluationObserver;
use App\Observers\TrainingInstructionObserver;
use App\Observers\TrainingProgramObserver;
use App\Observers\TrainingRecordObserver;
use App\Observers\UploadDokumentasiObserver;
use App\Observers\UploadFileObserver;
use Illuminate\Support\ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Register Model Observers for Audit Trail
        Karyawan::observe(KaryawanObserver::class);
        TrainingProgram::observe(TrainingProgramObserver::class);
        TrainingInstruction::observe(TrainingInstructionObserver::class);
        TrainingAttendance::observe(TrainingAttendanceObserver::class);
        TrainingRecord::observe(TrainingRecordObserver::class);
        TrainingEvaluation::observe(TrainingEvaluationObserver::class);
        KeyPerformanceIndicator::observe(KeyPerformanceIndicatorObserver::class);
        UploadFile::observe(UploadFileObserver::class);
        UploadDokumentasi::observe(UploadDokumentasiObserver::class);
    }
}
