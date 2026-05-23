<?php

namespace App\Filament\Resources\WesiteTemplateResource\Pages;

use App\Filament\Resources\WesiteTemplateResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListWesiteTemplates extends ListRecords
{
    protected static string $resource = WesiteTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
