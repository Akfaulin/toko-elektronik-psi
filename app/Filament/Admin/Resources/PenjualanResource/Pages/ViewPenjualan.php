<?php

namespace App\Filament\Admin\Resources\PenjualanResource\Pages;

use App\Filament\Admin\Resources\PenjualanResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPenjualan extends ViewRecord
{
    protected static string $resource = PenjualanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('print')
                ->label('Cetak Struk')
                ->icon('heroicon-o-printer')
                ->url(fn () => route('struk.print', $this->record->id))
                ->openUrlInNewTab(),
            Actions\Action::make('download')
                ->label('Download Struk')
                ->icon('heroicon-o-arrow-down-tray')
                ->url(fn () => route('struk.download', $this->record->id)),
        ];
    }
}

