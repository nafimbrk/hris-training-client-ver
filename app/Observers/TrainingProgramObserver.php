<?php

namespace App\Observers;

use App\Models\AuditTrail;
use App\Models\TrainingProgram;
use Illuminate\Support\Facades\Auth;

class TrainingProgramObserver
{
    public function created(TrainingProgram $trainingProgram): void
    {
        $this->logAudit('created', $trainingProgram);
    }

    public function updated(TrainingProgram $trainingProgram): void
    {
        $this->logAudit('updated', $trainingProgram);
    }

    public function deleted(TrainingProgram $trainingProgram): void
    {
        $this->logAudit('deleted', $trainingProgram);
    }

    protected function logAudit(string $action, TrainingProgram $trainingProgram): void
    {
        $user = Auth::user();

        AuditTrail::create([
            'user_id' => $user?->id,
            'action' => $action,
            'model_type' => get_class($trainingProgram),
            'model_id' => $trainingProgram->id,
            'old_values' => $action === 'created' ? null : $trainingProgram->getOriginal(),
            'new_values' => $action === 'deleted' ? null : $trainingProgram->toArray(),
            'description' => $this->getDescription($action, $trainingProgram),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    protected function getDescription(string $action, TrainingProgram $trainingProgram): string
    {
        $userName = Auth::user()?->name ?? 'System';
        $title = $trainingProgram->training_title;

        return match ($action) {
            'created' => "{$userName} membuat training program baru: {$title}",
            'updated' => "{$userName} mengupdate training program: {$title}",
            'deleted' => "{$userName} menghapus training program: {$title}",
            default => "{$userName} melakukan aksi {$action} pada training program: {$title}",
        };
    }
}
