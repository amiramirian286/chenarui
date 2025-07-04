<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SendResource\Pages;
use App\Filament\Resources\SendResource\RelationManagers;
use App\Models\Send;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SendResource extends Resource
{
    protected static ?string $model = Send::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'مدیریت ارسال';
    protected static ?string $navigationLabel = 'روش‌های ارسال';
    protected static ?int $navigationSort = 4;
    protected static ?string $title = 'روش ارسال';
    protected static ?string $modelLabel = 'روش ارسال';
    protected static ?string $pluralModelLabel  = 'روش ارسال';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(100)
                    ->label('عنوان روش'),

                Forms\Components\TextInput::make('price')
                    ->label('قیمت')
                    ->required()
                    ->numeric()
                    ->suffix('تومان')
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('نام روش'),
                Tables\Columns\TextColumn::make('price')->label('قیمت')->suffix(' تومان')->numeric(),


            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()->hidden(
                    function($record){
                        return $record->has_order();
                    }
                ),
                Tables\Actions\DeleteAction::make()->hidden(
                    function($record){
                        return $record->has_order();
                    }
                ),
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
            'index' => Pages\ListSends::route('/'),
            'create' => Pages\CreateSend::route('/create'),
            'edit' => Pages\EditSend::route('/{record}/edit'),
        ];
    }
}
