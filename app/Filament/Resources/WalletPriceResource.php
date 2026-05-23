<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WalletPriceResource\Pages;
use App\Filament\Resources\WalletPriceResource\RelationManagers;
use App\Models\WalletPrice;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WalletPriceResource extends Resource
{
    protected static ?string $model = WalletPrice::class;

    protected static ?string $navigationGroup = 'مدیریت اعضا';
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationLabel = 'مبلغ پیشنهادی';
    protected static ?string $title = 'مبلغ پیشنهادی';
    protected static ?string $modelLabel = 'مبلغ پیشنهادی';
    protected static ?string $pluralModelLabel = 'مبلغ پیشنهادی شارژ کیف‌پول';
    protected static bool $shouldRegisterNavigation = false;
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('price')
                    ->label('تعیین مبلغ')
                    ->numeric()
                    ->suffix('تومان'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('price')
                    ->label('مبلغ')
                    ->numeric()
                    ->searchable()
                    ->suffix('تومان')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWalletPrices::route('/'),
            'create' => Pages\CreateWalletPrice::route('/create'),
            'edit' => Pages\EditWalletPrice::route('/{record}/edit'),
        ];
    }
}
