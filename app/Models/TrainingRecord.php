<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingRecord extends Model
{
    protected $table = 'training_records';

    protected $fillable = [
        'kelompok',
        'nama_karyawan',
        'id_no',
        'position',
        'department',
        'training_details',
    ];

    protected $casts = [
        'training_details' => 'array',
    ];

    public function karyawan()
{
    return $this->belongsTo(\App\Models\Karyawan::class, 'id_no', 'nik');
}
}
