<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $table = 'karyawan';
    protected $guarded = ['id'];
    protected $fillable = [
        'nik',
        'nama_karyawan',
        'department',
        'seksi',
        'jabatan',
        'lok',
        'manager',
    ];
}
