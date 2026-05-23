<?php

namespace App\Filament\Resources\ApplicationServiceResource\Pages;

use App\Filament\Resources\ApplicationServiceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditApplicationService extends EditRecord
{
    protected static string $resource = ApplicationServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\DeleteAction::make(),
        ];
    }
}
