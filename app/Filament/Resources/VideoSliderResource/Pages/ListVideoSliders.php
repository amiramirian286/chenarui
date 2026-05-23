<?php

namespace App\Filament\Resources\VideoSliderResource\Pages;

use App\Filament\Resources\VideoSliderResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListVideoSliders extends ListRecords
{
    protected static string $resource = VideoSliderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
