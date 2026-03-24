<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KeyPerformanceIndicator extends Model
{
    protected $table = 'key_performance_indicators';

    protected $fillable = [
        'tanggal_dari',
        'tanggal_sampai',
        'aktual',
        'plan',
        'hasil',
    ];

    protected $casts = [
        'tanggal_dari' => 'date',
        'tanggal_sampai' => 'date',
    ];
}
