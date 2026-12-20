<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SoalMatematika extends Model
{
    use HasFactory;

    protected $fillable = [
        'urutan',
        'pertanyaan',
        'opsi_a',
        'opsi_b',
        'opsi_c',
        'opsi_d',
        'kunci',
        'aktif',
    ];

    protected $casts = [
        'urutan' => 'integer',
        'aktif'  => 'boolean',
    ];

    /**
     * Scope soal yang aktif dan diurutkan.
     */
    public function scopeAktif($query)
    {
        return $query->where('aktif', true)->orderBy('urutan')->orderBy('id');
    }
}

