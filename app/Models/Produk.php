<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    public $timestamps = false;
    protected $table = 'produk';
    protected $fillable = ['umkm_id', 'kategori_id', 'nama_produk', 'harga', 'stok_status', 'stok_jumlah', 'deskripsi', 'foto'];
    protected $casts = ['harga' => 'decimal:2', 'stok_jumlah' => 'integer'];

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class, 'umkm_id');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'produk_id');
    }

    public function ulasan(): HasMany
    {
        return $this->hasMany(Ulasan::class, 'produk_id');
    }

    public function getFotoUrlAttribute(): string
    {
        return asset($this->foto ?: 'images/placeholder-product.png');
    }
}
