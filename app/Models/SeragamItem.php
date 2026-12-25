<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeragamItem extends Model
{
    use HasFactory;

    public const DEFAULT_UKURAN = 'S,M,L,XL,2XL,3XL,4XL,5XL,6XL,Jumbo';

    protected $fillable = [
        'nama',
        'kategori',
        'harga_standar',
        'harga_jumbo',
        'punya_ukuran',
        'pilihan_ukuran',
        'urutan',
        'aktif',
        'wajib',
    ];

    protected $casts = [
        'harga_standar' => 'integer',
        'harga_jumbo'   => 'integer',
        'punya_ukuran'  => 'boolean',
        'urutan'        => 'integer',
        'aktif'         => 'boolean',
        'wajib'         => 'boolean',
    ];

    public function getDaftarUkuranAttribute(): array
    {
        if (!$this->punya_ukuran) {
            return [];
        }
        $raw = $this->pilihan_ukuran ?: self::DEFAULT_UKURAN;
        return array_values(array_filter(array_map('trim', explode(',', $raw))));
    }

    public function getPunyaVarianJumboAttribute(): bool
    {
        return !is_null($this->harga_jumbo) && $this->harga_jumbo > 0;
    }
}

