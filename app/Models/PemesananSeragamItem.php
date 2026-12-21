<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemesananSeragamItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'pemesanan_seragam_id',
        'seragam_item_id',
        'nama_item',
        'varian',
        'ukuran',
        'harga_satuan',
        'qty',
        'subtotal',
    ];

    protected $casts = [
        'harga_satuan' => 'integer',
        'qty'          => 'integer',
        'subtotal'     => 'integer',
    ];

    public function pemesanan()
    {
        return $this->belongsTo(PemesananSeragam::class, 'pemesanan_seragam_id');
    }

    public function seragamItem()
    {
        return $this->belongsTo(SeragamItem::class, 'seragam_item_id');
    }
}

