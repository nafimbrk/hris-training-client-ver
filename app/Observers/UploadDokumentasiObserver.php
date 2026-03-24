<?php

namespace App\Observers;

use App\Models\AuditTrail;
use App\Models\UploadDokumentasi;
use Illuminate\Support\Facades\Auth;

class UploadDokumentasiObserver
{
    public function created(UploadDokumentasi $uploadDokumentasi): void
    {
        $this->logAudit('created', $uploadDokumentasi);
    }

    public function updated(UploadDokumentasi $uploadDokumentasi): void
    {
        $this->logAudit('updated', $uploadDokumentasi);
    }

    public function deleted(UploadDokumentasi $uploadDokumentasi): void
    {
        $this->logAudit('deleted', $uploadDokumentasi);
    }

    protected function logAudit(string $action, UploadDokumentasi $uploadDokumentasi): void
    {
        $user = Auth::user();

        AuditTrail::create([
            'user_id' => $user?->id,
            'action' => $action,
            'model_type' => get_class($uploadDokumentasi),
            'model_id' => $uploadDokumentasi->id,
            'old_values' => $action === 'created' ? null : $uploadDokumentasi->getOriginal(),
            'new_values' => $action === 'deleted' ? null : $uploadDokumentasi->toArray(),
            'description' => $this->getDescription($action, $uploadDokumentasi),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    protected function getDescription(string $action, UploadDokumentasi $uploadDokumentasi): string
    {
        $userName = Auth::user()?->name ?? 'System';
        $fileName = $uploadDokumentasi->nama_file;

        return match ($action) {
            'created' => "{$userName} mengupload dokumentasi: {$fileName}",
            'updated' => "{$userName} mengupdate dokumentasi: {$fileName}",
            'deleted' => "{$userName} menghapus dokumentasi: {$fileName}",
            default => "{$userName} melakukan aksi {$action} pada dokumentasi: {$fileName}",
        };
    }
}
