<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NeighbourhoodResource\Pages;
use App\Filament\Resources\NeighbourhoodResource\RelationManagers;
use App\Models\City;
use App\Models\Neighbourhood;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class NeighbourhoodResource extends Resource
{
    protected static ?string $model = Neighbourhood::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'مدیریت ارسال';
    protected static ?int $navigationSort = 3;
    protected static ?string $modelLabel = 'محله';
    protected static ?string $navigationLabel = 'محله ها';
    protected static ?string $title = 'محله ها';
    protected static ?string $pluralModelLabel = 'محله ها';
    protected static bool $shouldRegisterNavigation = false;
    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Select::make('city_id')
                    ->options(
                        function () {
                            return City::all()->pluck('title', 'id');
                        }
                    )
                    ->required()
                    ->searchable()
                    ->preload()
                    ->label('نام شهر'),


                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(100)
                    ->label('نام محله'),

                Forms\Components\ToggleButtons::make('is_approved')
                    ->options([
                        '1' => 'در حال نمایش',
                        '0' => 'عدم نمایش'
                    ])
                    ->inline()
                    ->live()
                    ->default('1')
                    ->label('وضعیت نمایش'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('city.province.title')
                    ->searchable()
                    ->label('نام استان'),

                Tables\Columns\TextColumn::make('city.title')
                    ->searchable()
                    ->label('نام شهر'),

                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->label('نام محله'),


                Tables\Columns\SelectColumn::make('is_approved')
                    ->options([
                        '1' => 'در حال نمایش',
                        '0' => 'عدم نمایش'
                    ])
                    ->selectablePlaceholder(false)
                    ->searchable()
                    ->label('وضعیت نمایش'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListNeighbourhoods::route('/'),
            'create' => Pages\CreateNeighbourhood::route('/create'),
            'edit' => Pages\EditNeighbourhood::route('/{record}/edit'),
        ];
    }
}
