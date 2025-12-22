<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Penjualan;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class PenjualanChart extends ChartWidget
{
    protected static ?string $heading = 'Penjualan Per Bulan';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $months = [];
        $sales = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $months[] = $month->format('M Y');
            
            $total = Penjualan::whereYear('tanggal', $month->year)
                ->whereMonth('tanggal', $month->month)
                ->sum('total');
            
            $sales[] = $total;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Penjualan',
                    'data' => $sales,
                    'backgroundColor' => 'rgba(59, 130, 246, 0.5)',
                    'borderColor' => 'rgba(59, 130, 246, 1)',
                ],
            ],
            'labels' => $months,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}



