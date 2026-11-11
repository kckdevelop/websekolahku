<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NoboxSetting extends Model
{
    use HasFactory;

    protected $table = 'nobox_settings';

    protected $fillable = [
        'aktif',
        'gambar',
        'judul',
        'deskripsi',
        'link',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    /**
     * Retrieve the single NoboxSetting record, or initialize and return a default one.
     */
    public static function getSingle(): self
    {
        return self::firstOrCreate(
            ['id' => 1],
            [
                'aktif' => false,
            ]
        );
    }
}
