<?php

namespace App\Filament\Resources\CustomerLogoResource\Pages;

use App\Filament\Resources\CustomerLogoResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCustomerLogo extends EditRecord
{
    protected static string $resource = CustomerLogoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
