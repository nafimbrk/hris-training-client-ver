<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UploadDokumentasi extends Model
{
    protected $table = 'upload_dokumentasis';

    protected $fillable = [
        'nama_file',
        'file_path',
        'file_type',
        'file_size',
        'tipe_konten',
        'uploaded_by',
        'keterangan',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
