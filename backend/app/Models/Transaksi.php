<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaksi extends Model
{
    // Kolom yang boleh diisi
    protected $fillable = [
        'user_id', 
        'total', 
        'bayar', 
        'kembalian'
    ];

    /**
     * Relasi: Transaksi ini dibuat oleh seorang User/Kasir
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Satu transaksi memiliki banyak Detail Transaksi (Barang)
     */
    public function details(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class);
    }
}