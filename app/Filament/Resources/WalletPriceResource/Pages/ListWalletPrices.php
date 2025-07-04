<?php

namespace App\Filament\Resources\WalletPriceResource\Pages;

use App\Filament\Resources\WalletPriceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListWalletPrices extends ListRecords
{
    protected static string $resource = WalletPriceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
