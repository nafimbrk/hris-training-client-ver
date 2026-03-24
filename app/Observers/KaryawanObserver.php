<?php

namespace App\Observers;

use App\Models\AuditTrail;
use App\Models\Karyawan;
use Illuminate\Support\Facades\Auth;

class KaryawanObserver
{
    /**
     * Handle the Karyawan "created" event.
     */
    public function created(Karyawan $karyawan): void
    {
        $this->logAudit('created', $karyawan);
    }

    /**
     * Handle the Karyawan "updated" event.
     */
    public function updated(Karyawan $karyawan): void
    {
        $this->logAudit('updated', $karyawan);
    }

    /**
     * Handle the Karyawan "deleted" event.
     */
    public function deleted(Karyawan $karyawan): void
    {
        $this->logAudit('deleted', $karyawan);
    }

    /**
     * Log the audit trail.
     */
    protected function logAudit(string $action, Karyawan $karyawan): void
    {
        $user = Auth::user();

        AuditTrail::create([
            'user_id' => $user?->id,
            'action' => $action,
            'model_type' => get_class($karyawan),
            'model_id' => $karyawan->id,
            'old_values' => $action === 'created' ? null : $karyawan->getOriginal(),
            'new_values' => $action === 'deleted' ? null : $karyawan->toArray(),
            'description' => $this->getDescription($action, $karyawan),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * Get description for the audit log.
     */
    protected function getDescription(string $action, Karyawan $karyawan): string
    {
        $userName = Auth::user()?->name ?? 'System';
        $karyawanName = $karyawan->nama_karyawan;

        return match ($action) {
            'created' => "{$userName} membuat karyawan baru: {$karyawanName}",
            'updated' => "{$userName} mengupdate data karyawan: {$karyawanName}",
            'deleted' => "{$userName} menghapus karyawan: {$karyawanName}",
            default => "{$userName} melakukan aksi {$action} pada karyawan: {$karyawanName}",
        };
    }
}
