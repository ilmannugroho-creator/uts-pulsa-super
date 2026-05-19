<?php

namespace App\Filament\Widgets;

use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Produk;
use App\Models\Transaksi;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Pelanggan', Pelanggan::count()),
            Stat::make('Produk', Produk::count()),
            Stat::make('Transaksi', Transaksi::count()),
            Stat::make('Revenue', 'Rp '.number_format(Pembayaran::sum('total_bayar'), 0, ',', '.')),
        ];
    }
}
