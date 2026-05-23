<?php

namespace App\Filament\Resources\WesiteTemplateFeatureResource\Pages;

use App\Filament\Resources\WesiteTemplateFeatureResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditWesiteTemplateFeature extends EditRecord
{
    protected static string $resource = WesiteTemplateFeatureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
