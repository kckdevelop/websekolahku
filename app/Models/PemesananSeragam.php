<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemesananSeragam extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_pemesanan',
        'pendaftaran_id',
        'no_daftar',
        'nama_pemesan',
        'jurusan',
        'no_hp',
        'tanggal_pesan',
        'total_harga',
        'status',
        'catatan',
        'petugas',
    ];

    protected $casts = [
        'tanggal_pesan' => 'date',
        'total_harga'   => 'integer',
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    public function items()
    {
        return $this->hasMany(PemesananSeragamItem::class);
    }

    public static function generateKode(): string
    {
        $prefix = 'SRG-' . date('Ymd') . '-';
        $last = self::where('kode_pemesanan', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->first();

        $nextNumber = 1;
        if ($last) {
            $parts = explode('-', $last->kode_pemesanan);
            $nextNumber = ((int) end($parts)) + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}

