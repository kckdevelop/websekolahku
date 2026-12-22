<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AntrianLogPanggilan extends Model
{
    use HasFactory;

    protected $table = 'antrian_log_panggilans';

    protected $fillable = [
        'nomor_antrian',
        'unit_id',
        'loket_id',
        'dipanggil_at',
        'diproses_at',
        'status',
    ];

    protected $casts = [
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

