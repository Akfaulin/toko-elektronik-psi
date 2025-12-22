<?php

namespace App\Filament\Kasir\Widgets;

use App\Models\Penjualan;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;
use Illuminate\Support\Carbon;

class KasirStats extends BaseWidget
{
    protected function getStats(): array
    {
        $today = Carbon::today();
        $userId = auth()->id();

        $transaksiHariIni = Penjualan::where('pengguna_id', $userId)
            ->whereDate('tanggal', $today)
            ->count();

        $omzetHariIni = Penjualan::where('pengguna_id', $userId)
            ->whereDate('tanggal', $today)
            ->sum('total');

        $transaksiBulanIni = Penjualan::where('pengguna_id', $userId)
            ->whereYear('tanggal', $today->year)
            ->whereMonth('tanggal', $today->month)
            ->count();

        return [
            Stat::make('Transaksi Hari Ini', $transaksiHariIni)
                ->description('Transaksi hari ini')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('success'),
            Stat::make('Omzet Hari Ini', Number::currency($omzetHariIni, 'IDR'))
                ->description('Total penjualan hari ini')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('success'),
            Stat::make('Transaksi Bulan Ini', $transaksiBulanIni)
                ->description('Transaksi bulan ini')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('info'),
        ];
    }
}



