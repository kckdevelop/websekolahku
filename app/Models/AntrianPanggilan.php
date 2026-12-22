<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AntrianPanggilan extends Model
{
    use HasFactory;

    protected $table = 'antrian_panggilans';

    protected $fillable = [
        'unit_id',
        'loket_id',
        'nomor_antrian',
        'status',
        'is_announced',
        'dipanggil_at',
        'diproses_at',
    ];

    protected $casts = [
        'is_announced' => 'boolean',
        'dipanggil_at' => 'datetime',
        'diproses_at' => 'datetime',
    ];

    public function unit()
    {
        return $this->belongsTo(AntrianUnit::class, 'unit_id');
    }

    public function loket()
    {
        return $this->belongsTo(AntrianLoket::class, 'loket_id');
    }
}

