<?php

namespace App\Filament\Admin\Resources\DiskonResource\Pages;

use App\Filament\Admin\Resources\DiskonResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDiskon extends ListRecords
{
    protected static string $resource = DiskonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}



