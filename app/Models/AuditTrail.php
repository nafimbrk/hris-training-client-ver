<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditTrail extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'action',
        'model_type',
        'model_id',
        'old_values',
        'new_values',
        'description',
        'ip_address',
        'user_agent',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
    ];

    /**
     * Get the user that performed the action.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the audited model.
     */
    public function auditable()
    {
        return $this->morphTo();
    }

    /**
     * Scope to filter by action type.
     */
    public function scopeWithAction($query, $action)
    {
        if ($action) {
            return $query->where('action', $action);
        }
        return $query;
    }

    /**
     * Scope to filter by model type.
     */
    public function scopeWithModel($query, $modelType)
    {
        if ($modelType) {
            return $query->where('model_type', $modelType);
        }
        return $query;
    }

    /**
     * Scope to filter by date range.
     */
    public function scopeWithDateRange($query, $startDate, $endDate)
    {
        if ($startDate && $endDate) {
            return $query->whereBetween('created_at', [$startDate, $endDate]);
        }
        return $query;
    }

    /**
     * Get human readable model name.
     */
    public function getModelNameAttribute(): string
    {
        $classMap = [
            'App\Models\Karyawan' => 'Karyawan',
            'App\Models\TrainingProgram' => 'Training Program',
            'App\Models\TrainingInstruction' => 'Training Instruction',
            'App\Models\TrainingAttendance' => 'Training Attendance',
            'App\Models\TrainingRecord' => 'Training Record',
            'App\Models\TrainingEvaluation' => 'Training Evaluation',
            'App\Models\KeyPerformanceIndicator' => 'KPI',
            'App\Models\UploadFormulir' => 'Upload Formulir',
            'App\Models\UploadDokumentasi' => 'Upload Dokumentasi',
            'App\Models\UploadFile' => 'Upload File',
        ];

        return $classMap[$this->model_type] ?? str_replace('App\Models\\', '', $this->model_type);
    }

    /**
     * Get description of the changed item.
     */
    public function getItemDescriptionAttribute(): string
    {
        $values = $this->action === 'deleted' ? $this->old_values : $this->new_values;

        if (!$values) {
            return 'ID: ' . $this->model_id;
        }

        // Try to get a meaningful name from the values
        $nameFields = [
            'App\Models\Karyawan' => 'nama_karyawan',
            'App\Models\TrainingProgram' => 'training_title',
            'App\Models\TrainingInstruction' => 'judul_pelatihan',
            'App\Models\UploadFormulir' => 'nama_file',
            'App\Models\UploadDokumentasi' => 'nama_file',
            'App\Models\UploadFile' => 'nama_file', 
        ];

        $field = $nameFields[$this->model_type] ?? null;

        if ($field && isset($values[$field])) {
            return $values[$field];
        }

        return 'ID: ' . $this->model_id;
    }
}
