<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PesanBalasan extends Model
{
    protected $table = 'pesan_balasans';

    protected $fillable = [
        'pesan_id',
        'user_id',
        'balasan',
    ];

    public function pesan(): BelongsTo
    {
        return $this->belongsTo(Pesan::class, 'pesan_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

