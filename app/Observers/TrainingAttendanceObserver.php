<?php

namespace App\Observers;

use App\Models\AuditTrail;
use App\Models\TrainingAttendance;
use Illuminate\Support\Facades\Auth;

class TrainingAttendanceObserver
{
    public function created(TrainingAttendance $trainingAttendance): void
    {
        $this->logAudit('created', $trainingAttendance);
    }

    public function updated(TrainingAttendance $trainingAttendance): void
    {
        $this->logAudit('updated', $trainingAttendance);
    }

    public function deleted(TrainingAttendance $trainingAttendance): void
    {
        $this->logAudit('deleted', $trainingAttendance);
    }

    protected function logAudit(string $action, TrainingAttendance $trainingAttendance): void
    {
        $user = Auth::user();

        AuditTrail::create([
            'user_id' => $user?->id,
            'action' => $action,
            'model_type' => get_class($trainingAttendance),
            'model_id' => $trainingAttendance->id,
            'old_values' => $action === 'created' ? null : $trainingAttendance->getOriginal(),
            'new_values' => $action === 'deleted' ? null : $trainingAttendance->toArray(),
            'description' => $this->getDescription($action, $trainingAttendance),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    protected function getDescription(string $action, TrainingAttendance $trainingAttendance): string
    {
        $userName = Auth::user()?->name ?? 'System';

        return match ($action) {
            'created' => "{$userName} membuat training attendance baru",
            'updated' => "{$userName} mengupdate training attendance",
            'deleted' => "{$userName} menghapus training attendance",
            default => "{$userName} melakukan aksi {$action} pada training attendance",
        };
    }
}
