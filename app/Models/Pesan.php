<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesan extends Model
{
    protected $table = 'pesans';

    protected $fillable = [
        'nama',
        'email',
        'subjek',
        'pesan',
    ];

    public function balasans(): HasMany
    {
        return $this->hasMany(PesanBalasan::class, 'pesan_id')->orderBy('created_at', 'asc');
    }
}
