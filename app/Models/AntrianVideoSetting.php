<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AntrianVideoSetting extends Model
{
    use HasFactory;

    protected $table = 'antrian_video_settings';

    protected $fillable = [
        'title',
        'video_path',
        'embed_url',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}

