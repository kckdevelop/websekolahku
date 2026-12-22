<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AntrianRunningText extends Model
{
    use HasFactory;

    protected $table = 'antrian_running_texts';

    protected $fillable = [
        'text',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}

