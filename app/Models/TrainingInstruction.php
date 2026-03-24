<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingInstruction extends Model
{
    protected $table = 'training_instruction';
    protected $guarded = ['id'];
    protected $fillable = [
        'kelompok',
        'tempat',
        'tanggal',
        'waktu_dari',
        'waktu_sampai',
        'judul_pelatihan',
        'tujuan',
        'instruktur',
        'dipersiapkan_oleh',
        'disetujui_oleh',
        'participants',
        'equipment',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'participants' => 'array',
        'equipment' => 'array',
    ];
}
