<?php

namespace App\Observers;

use App\Models\AuditTrail;
use App\Models\UploadFile;
use Illuminate\Support\Facades\Auth;

class UploadFileObserver
{
    public function created(UploadFile $uploadFormulir): void
    {
        $this->logAudit('created', $uploadFormulir);
    }

    public function updated(UploadFile $uploadFormulir): void
    {
        $this->logAudit('updated', $uploadFormulir);
    }

    public function deleted(UploadFile $uploadFormulir): void
    {
        $this->logAudit('deleted', $uploadFormulir);
    }

    protected function logAudit(string $action, UploadFile $uploadFormulir): void
    {
        $user = Auth::user();

        AuditTrail::create([
            'user_id' => $user?->id,
            'action' => $action,
            'model_type' => get_class($uploadFormulir),
            'model_id' => $uploadFormulir->id,
            'old_values' => $action === 'created' ? null : $uploadFormulir->getOriginal(),
            'new_values' => $action === 'deleted' ? null : $uploadFormulir->toArray(),
            'description' => $this->getDescription($action, $uploadFormulir),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    protected function getDescription(string $action, UploadFile $uploadFormulir): string
    {
        $userName = Auth::user()?->name ?? 'System';
        $fileName = $uploadFormulir->nama_file;

        return match ($action) {
            'created' => "{$userName} mengupload file formulir: {$fileName}",
            'updated' => "{$userName} mengupdate file formulir: {$fileName}",
            'deleted' => "{$userName} menghapus file formulir: {$fileName}",
            default => "{$userName} melakukan aksi {$action} pada file formulir: {$fileName}",
        };
    }
}
