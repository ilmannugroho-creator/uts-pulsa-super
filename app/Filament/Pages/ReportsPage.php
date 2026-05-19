<?php

namespace App\Filament\Pages;

use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Produk;
use App\Models\Transaksi;
use Filament\Pages\Page;

class ReportsPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationGroup = 'Laporan';

    protected static string $view = 'filament.pages.reports-page';

    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole('admin') ?? false;
    }

    public function getStats(): array
    {
        return [
            'Total Pelanggan' => Pelanggan::count(),
            'Total Produk' => Produk::count(),
            'Total Transaksi' => Transaksi::count(),
            'Total Pembayaran' => Pembayaran::count(),
            'Total Revenue' => Pembayaran::sum('total_bayar'),
        ];
    }
}
