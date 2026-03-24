<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingAttendance extends Model
{
    protected $table = 'training_attendance';

    protected $fillable = [
        'kelompok',
        'tempat',
        'tanggal',
        'waktu_dari',
        'waktu_sampai',
        'topik',
        'instruktur',
        'jabatan',
        'remarks',
        'participants',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'participants' => 'array',
    ];
}
