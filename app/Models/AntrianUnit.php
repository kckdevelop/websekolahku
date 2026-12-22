<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AntrianUnit extends Model
{
    use HasFactory;

    protected $table = 'antrian_units';

    protected $fillable = [
        'unit',
        'kode_unit',
        'status',
    ];

    public function lokets()
    {
        return $this->hasMany(AntrianLoket::class, 'unit_id');
    }

    public function panggilans()
    {
        return $this->hasMany(AntrianPanggilan::class, 'unit_id');
    }
}

