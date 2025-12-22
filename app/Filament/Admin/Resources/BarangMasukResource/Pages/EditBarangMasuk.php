<?php

namespace App\Filament\Admin\Resources\BarangMasukResource\Pages;

use App\Filament\Admin\Resources\BarangMasukResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBarangMasuk extends EditRecord
{
    protected static string $resource = BarangMasukResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Calculate total from details
        $total = 0;
        if (isset($data['detailBarangMasuk'])) {
            foreach ($data['detailBarangMasuk'] as $detail) {
                $total += $detail['subtotal'] ?? 0;
            }
        }
        $data['total'] = $total;
        
        return $data;
    }
}



