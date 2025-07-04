<?php

namespace App\Filament\Resources\VarietyResource\Pages;

use App\Filament\Resources\VarietyResource;
use App\Models\Variety;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditVariety extends EditRecord
{
    protected static string $resource = VarietyResource::class;

    protected function getHeaderActions(): array
    {
        
        return [
            // Actions\DeleteAction::make(),
        ];
    }


}
