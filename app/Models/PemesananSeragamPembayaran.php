<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemesananSeragamPembayaran extends Model
{
    use HasFactory;

    protected $table = 'pemesanan_seragam_pembayarans';

    protected $fillable = [
        'pemesanan_seragam_id',
        'tanggal_bayar',
        'nominal',
        'metode',
        'keterangan',
        'petugas',
    ];

    protected $casts = [
        'tanggal_bayar' => 'date',
        'nominal'       => 'integer',
    ];

    public function pemesananSeragam()
    {
        return $this->belongsTo(PemesananSeragam::class);
    }
}

