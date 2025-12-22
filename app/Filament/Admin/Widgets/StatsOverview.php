<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Barang;
use App\Models\Supplier;
use App\Models\Penjualan;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalBarang = Barang::where('aktif', true)->count();
        $totalSupplier = Supplier::count();
        $totalTransaksi = Penjualan::count();
        $totalPenjualan = Penjualan::sum('total');
        $stokMenipis = Barang::where('aktif', true)->where('stok', '<', 10)->count();

        return [
            Stat::make('Total Barang', $totalBarang)
                ->description('Barang aktif')
                ->descriptionIcon('heroicon-m-cube')
                ->color('success'),
            Stat::make('Total Supplier', $totalSupplier)
                ->description('Supplier terdaftar')
                ->descriptionIcon('heroicon-m-building-office')
                ->color('info'),
            Stat::make('Total Transaksi', $totalTransaksi)
                ->description('Penjualan')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('warning'),
            Stat::make('Total Penjualan', Number::currency($totalPenjualan, 'IDR'))
                ->description('Omzet total')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('success'),
            Stat::make('Stok Menipis', $stokMenipis)
                ->description('Barang perlu restock')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($stokMenipis > 0 ? 'danger' : 'success'),
        ];
    }
}



