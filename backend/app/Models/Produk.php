<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    // Agar bisa input data sekaligus (Mass Assignment)
    protected $fillable = [
        'nama', 
        'harga', 
        'stok', 
        'gambar'
    ];

    /**
     * Relasi: Satu produk bisa muncul di banyak Detail Transaksi
     */
    public function detailTransaksis(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class);
    }
}
