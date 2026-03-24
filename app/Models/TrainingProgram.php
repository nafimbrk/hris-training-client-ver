<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingProgram extends Model
{
    protected $table = 'training_program';
    protected $guarded = ['id'];
    protected $fillable = [
        'training_title',
        'department',
        'type',
        'location',
        'training_date',
        'training_status',
        'training_date_2',
        'training_status_2',
        'training_date_3',
        'training_status_3',
        'training_date_4',
        'training_status_4',
        'training_date_5',
        'training_status_5',
        'evaluation_date',
        'status_training',
        'remarks',
        'participants',
    ];

    protected $casts = [
        'training_date' => 'date',
        'training_date_2' => 'date',
        'training_date_3' => 'date',
        'training_date_4' => 'date',
        'training_date_5' => 'date',
        'evaluation_date' => 'date',
        'participants' => 'array',
    ];
}
