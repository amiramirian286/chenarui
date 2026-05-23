<?php

namespace App\Filament\Resources\ApplicationServiceResource\Pages;

use App\Filament\Resources\ApplicationServiceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListApplicationServices extends ListRecords
{
    protected static string $resource = ApplicationServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
