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
        'total_bayar',
        'status_pembayaran',
        'status',
        'catatan',
        'petugas',
    ];

    protected $casts = [
        'tanggal_pesan' => 'date',
        'total_harga'   => 'integer',
        'total_bayar'   => 'integer',
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    public function items()
    {
        return $this->hasMany(PemesananSeragamItem::class);
    }

    public function pembayarans()
    {
        return $this->hasMany(PemesananSeragamPembayaran::class)
            ->orderByDesc('tanggal_bayar')
            ->orderByDesc('id');
    }

    public function getSisaBayarAttribute(): int
    {
        return max(0, (int) $this->total_harga - (int) $this->total_bayar);
    }

    public function getPersenBayarAttribute(): int
    {
        if ($this->total_harga <= 0) {
            return 0;
        }
        return (int) min(100, round(($this->total_bayar / $this->total_harga) * 100));
    }

    public function recalculatePembayaran(): void
    {
        $totalBayar = (int) $this->pembayarans()->sum('nominal');
        $totalHarga = (int) $this->total_harga;

        if ($totalBayar <= 0) {
            $status = 'belum_bayar';
        } elseif ($totalHarga > 0 && $totalBayar >= $totalHarga) {
            $status = 'lunas';
        } else {
            $status = 'cicilan';
        }

        $this->update([
            'total_bayar'       => $totalBayar,
            'status_pembayaran' => $status,
        ]);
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

