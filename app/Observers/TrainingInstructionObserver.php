<?php

namespace App\Observers;

use App\Models\AuditTrail;
use App\Models\TrainingInstruction;
use Illuminate\Support\Facades\Auth;

class TrainingInstructionObserver
{
    public function created(TrainingInstruction $trainingInstruction): void
    {
        $this->logAudit('created', $trainingInstruction);
    }

    public function updated(TrainingInstruction $trainingInstruction): void
    {
        $this->logAudit('updated', $trainingInstruction);
    }

    public function deleted(TrainingInstruction $trainingInstruction): void
    {
        $this->logAudit('deleted', $trainingInstruction);
    }

    protected function logAudit(string $action, TrainingInstruction $trainingInstruction): void
    {
        $user = Auth::user();

        AuditTrail::create([
            'user_id' => $user?->id,
            'action' => $action,
            'model_type' => get_class($trainingInstruction),
            'model_id' => $trainingInstruction->id,
            'old_values' => $action === 'created' ? null : $trainingInstruction->getOriginal(),
            'new_values' => $action === 'deleted' ? null : $trainingInstruction->toArray(),
            'description' => $this->getDescription($action, $trainingInstruction),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    protected function getDescription(string $action, TrainingInstruction $trainingInstruction): string
    {
        $userName = Auth::user()?->name ?? 'System';
        $title = $trainingInstruction->judul_pelatihan;

        return match ($action) {
            'created' => "{$userName} membuat training instruction baru: {$title}",
            'updated' => "{$userName} mengupdate training instruction: {$title}",
            'deleted' => "{$userName} menghapus training instruction: {$title}",
            default => "{$userName} melakukan aksi {$action} pada training instruction: {$title}",
        };
    }
}
