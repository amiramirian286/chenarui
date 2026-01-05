<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
            // Action::make('custom_link')
            //     ->label('اکسل قیمت گذاری')
            //     ->url(route('excel.product')) // لینک موردنظر
            //     ->color('primary') // رنگ دکمه (optional)
            //     ->icon('heroicon-o-document-text') // آیکون (optional)
            //     ->openUrlInNewTab(), // باز شدن در تب جدید
        ];
    }
}
