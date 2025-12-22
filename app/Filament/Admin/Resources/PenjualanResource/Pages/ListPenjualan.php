<?php

namespace App\Filament\Admin\Resources\PenjualanResource\Pages;

use App\Filament\Admin\Resources\PenjualanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\URL;

class ListPenjualan extends ListRecords
{
    protected static string $resource = PenjualanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('export')
                ->label('Export PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->url(fn () => $this->getExportUrl())
                ->openUrlInNewTab(),
        ];
    }

    protected function getExportUrl(): string
    {
        // Export all filtered records
        // Filters will be applied on the controller side
        return route('laporan.export');
    }
}

