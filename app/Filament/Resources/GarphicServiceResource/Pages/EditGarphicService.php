<?php

namespace App\Filament\Resources\GarphicServiceResource\Pages;

use App\Filament\Resources\GarphicServiceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGarphicService extends EditRecord
{
    protected static string $resource = GarphicServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\DeleteAction::make(),
        ];
    }
}
