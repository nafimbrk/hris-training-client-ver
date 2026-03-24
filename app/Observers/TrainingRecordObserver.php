<?php

namespace App\Observers;

use App\Models\AuditTrail;
use App\Models\TrainingRecord;
use Illuminate\Support\Facades\Auth;

class TrainingRecordObserver
{
    public function created(TrainingRecord $trainingRecord): void
    {
        $this->logAudit('created', $trainingRecord);
    }

    public function updated(TrainingRecord $trainingRecord): void
    {
        $this->logAudit('updated', $trainingRecord);
    }

    public function deleted(TrainingRecord $trainingRecord): void
    {
        $this->logAudit('deleted', $trainingRecord);
    }

    protected function logAudit(string $action, TrainingRecord $trainingRecord): void
    {
        $user = Auth::user();

        AuditTrail::create([
            'user_id' => $user?->id,
            'action' => $action,
            'model_type' => get_class($trainingRecord),
            'model_id' => $trainingRecord->id,
            'old_values' => $action === 'created' ? null : $trainingRecord->getOriginal(),
            'new_values' => $action === 'deleted' ? null : $trainingRecord->toArray(),
            'description' => $this->getDescription($action, $trainingRecord),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    protected function getDescription(string $action, TrainingRecord $trainingRecord): string
    {
        $userName = Auth::user()?->name ?? 'System';

        return match ($action) {
            'created' => "{$userName} membuat training record baru",
            'updated' => "{$userName} mengupdate training record",
            'deleted' => "{$userName} menghapus training record",
            default => "{$userName} melakukan aksi {$action} pada training record",
        };
    }
}
