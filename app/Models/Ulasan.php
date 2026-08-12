<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ulasan extends Model
{
    public $timestamps = false;
    protected $table = 'ulasan';
    protected $fillable = ['pesanan_id', 'produk_id', 'pembeli_id', 'rating', 'komentar'];
    protected $casts = ['rating' => 'integer', 'created_at' => 'datetime'];

    public function pembeli(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pembeli_id');
    }
}
