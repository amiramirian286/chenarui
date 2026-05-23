<?php

namespace App\Filament\Resources\GarphicServiceResource\Pages;

use App\Filament\Resources\GarphicServiceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGarphicServices extends ListRecords
{
    protected static string $resource = GarphicServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
