<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $fillable = [
        'transaksi_id',
        'metode_pembayaran',
        'waktu_bayar',
        'total_bayar',
    ];

    protected function casts(): array
    {
        return [
            'waktu_bayar' => 'datetime',
            'total_bayar' => 'decimal:2',
        ];
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class);
    }
}
