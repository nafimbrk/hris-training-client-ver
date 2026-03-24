<?php

namespace App\Observers;

use App\Models\AuditTrail;
use App\Models\TrainingEvaluation;
use Illuminate\Support\Facades\Auth;

class TrainingEvaluationObserver
{
    public function created(TrainingEvaluation $trainingEvaluation): void
    {
        $this->logAudit('created', $trainingEvaluation);
    }

    public function updated(TrainingEvaluation $trainingEvaluation): void
    {
        $this->logAudit('updated', $trainingEvaluation);
    }

    public function deleted(TrainingEvaluation $trainingEvaluation): void
    {
        $this->logAudit('deleted', $trainingEvaluation);
    }

    protected function logAudit(string $action, TrainingEvaluation $trainingEvaluation): void
    {
        $user = Auth::user();

        AuditTrail::create([
            'user_id' => $user?->id,
            'action' => $action,
            'model_type' => get_class($trainingEvaluation),
            'model_id' => $trainingEvaluation->id,
            'old_values' => $action === 'created' ? null : $trainingEvaluation->getOriginal(),
            'new_values' => $action === 'deleted' ? null : $trainingEvaluation->toArray(),
            'description' => $this->getDescription($action, $trainingEvaluation),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    protected function getDescription(string $action, TrainingEvaluation $trainingEvaluation): string
    {
        $userName = Auth::user()?->name ?? 'System';

        return match ($action) {
            'created' => "{$userName} membuat training evaluation baru",
            'updated' => "{$userName} mengupdate training evaluation",
            'deleted' => "{$userName} menghapus training evaluation",
            default => "{$userName} melakukan aksi {$action} pada training evaluation",
        };
    }
}
