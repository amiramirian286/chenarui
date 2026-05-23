<?php

namespace App\Filament\Resources\WebProductResource\Pages;

use App\Filament\Resources\WebProductResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditWebProduct extends EditRecord
{
    protected static string $resource = WebProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
