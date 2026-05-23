<?php

namespace App\Filament\Resources\WebProductResource\Pages;

use App\Filament\Resources\WebProductResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListWebProducts extends ListRecords
{
    protected static string $resource = WebProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
