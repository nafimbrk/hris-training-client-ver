<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingEvaluation extends Model
{
    protected $table = 'training_evaluations';

    protected $fillable = [
        'judul_pelatihan',
        'nama_penilai',
        'penilai_nik',
        'departemen',
        'jabatan',
        'before_training',
        'after_training',
        'komentar',
        'training_ulang',
        'nama_peserta',
        'peserta_nik',
        'departemen_peserta',
        'jabatan_peserta',
        'seksi_peserta',
        'tanggal'
    ];

    protected $casts = [
        'before_training' => 'array',
        'after_training' => 'array',
        'tanggal' => 'date',
    ];

    public function peserta()
{
    // peserta_nik di training_evaluations = nik di karyawan
    return $this->belongsTo(\App\Models\Karyawan::class, 'peserta_nik', 'nik');
}
}
