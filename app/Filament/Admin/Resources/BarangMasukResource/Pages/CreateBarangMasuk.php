<?php

namespace App\Filament\Admin\Resources\BarangMasukResource\Pages;

use App\Filament\Admin\Resources\BarangMasukResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateBarangMasuk extends CreateRecord
{
    protected static string $resource = BarangMasukResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['pengguna_id'] = auth()->id();
        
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

    protected function afterCreate(): void
    {
        // Update stock
        $barangMasuk = $this->record;
        foreach ($barangMasuk->detailBarangMasuk as $detail) {
            $barang = $detail->barang;
            $barang->stok += $detail->jumlah;
            $barang->save();
        }
    }
}



