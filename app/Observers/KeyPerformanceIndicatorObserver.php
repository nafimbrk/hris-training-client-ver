<?php

namespace App\Observers;

use App\Models\AuditTrail;
use App\Models\KeyPerformanceIndicator;
use Illuminate\Support\Facades\Auth;

class KeyPerformanceIndicatorObserver
{
    public function created(KeyPerformanceIndicator $keyPerformanceIndicator): void
    {
        $this->logAudit('created', $keyPerformanceIndicator);
    }

    public function updated(KeyPerformanceIndicator $keyPerformanceIndicator): void
    {
        $this->logAudit('updated', $keyPerformanceIndicator);
    }

    public function deleted(KeyPerformanceIndicator $keyPerformanceIndicator): void
    {
        $this->logAudit('deleted', $keyPerformanceIndicator);
    }

    protected function logAudit(string $action, KeyPerformanceIndicator $keyPerformanceIndicator): void
    {
        $user = Auth::user();

        AuditTrail::create([
            'user_id' => $user?->id,
            'action' => $action,
            'model_type' => get_class($keyPerformanceIndicator),
            'model_id' => $keyPerformanceIndicator->id,
            'old_values' => $action === 'created' ? null : $keyPerformanceIndicator->getOriginal(),
            'new_values' => $action === 'deleted' ? null : $keyPerformanceIndicator->toArray(),
            'description' => $this->getDescription($action, $keyPerformanceIndicator),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    protected function getDescription(string $action, KeyPerformanceIndicator $keyPerformanceIndicator): string
    {
        $userName = Auth::user()?->name ?? 'System';

        return match ($action) {
            'created' => "{$userName} membuat KPI baru",
            'updated' => "{$userName} mengupdate KPI",
            'deleted' => "{$userName} menghapus KPI",
            default => "{$userName} melakukan aksi {$action} pada KPI",
        };
    }
}
