<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    protected $fillable = [
        'nama_paket',
        'kuota_gb',
        'masa_aktif_hari',
        'harga',
    ];

    protected function casts(): array
    {
        return [
            'kuota_gb' => 'integer',
            'masa_aktif_hari' => 'integer',
            'harga' => 'decimal:2',
        ];
    }

    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }
}
