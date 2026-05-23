<?php

namespace App\Filament\Resources\SeoServiceResource\Pages;

use App\Filament\Resources\SeoServiceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSeoServices extends ListRecords
{
    protected static string $resource = SeoServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
