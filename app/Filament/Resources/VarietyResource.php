<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VarietyResource\Pages;
use App\Filament\Resources\VarietyResource\RelationManagers;
use App\Filament\Resources\VarietyResource\RelationManagers\VarietyDetailsRelationManager;
use App\Models\Variety;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VarietyResource extends Resource
{
    protected static ?string $model = Variety::class;

    protected static ?string $navigationGroup = 'مدیریت فروشگاه';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'تنوع‌ها';
    protected static ?int $navigationSort = 3;
    protected static ?string $title = 'تنوع‌ها';
    protected static ?string $modelLabel = 'تنوع';
    protected static ?string $pluralModelLabel  = 'تنوع‌ها';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(100)
                    ->label('نام تنوع'),


                Forms\Components\ToggleButtons::make('have_color')
                    ->options([
                        '1' => 'بله',
                        '0' => 'خیر'
                    ])
                    ->inline()
                    ->live()
                    ->default('0')
                    ->label('تنوع دارای رنگ است؟'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->label('عنوان تنوع'),

                Tables\Columns\TextColumn::make('have_color')
                    ->searchable()
                    ->formatStateUsing(fn($state) => $state ? 'دارد' : 'ندارد')
                    ->label('رنگ'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make()->hidden(
                    function($record){
                        return $record->has_order();
                    }
                )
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
            VarietyDetailsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVarieties::route('/'),
            'create' => Pages\CreateVariety::route('/create'),
            'edit' => Pages\EditVariety::route('/{record}/edit'),
        ];
    }



}
