<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AntrianLoket extends Model
{
    use HasFactory;

    protected $table = 'antrian_lokets';

    protected $fillable = [
        'nama_loket',
        'unit_id',
        'user_id',
        'status',
    ];

    public function unit()
    {
        return $this->belongsTo(AntrianUnit::class, 'unit_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function panggilans()
    {
        return $this->hasMany(AntrianPanggilan::class, 'loket_id');
    }
}

