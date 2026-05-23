<?php

namespace App\Filament\Resources\SeoServiceResource\Pages;

use App\Filament\Resources\SeoServiceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSeoService extends EditRecord
{
    protected static string $resource = SeoServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\DeleteAction::make(),
        ];
    }
}
