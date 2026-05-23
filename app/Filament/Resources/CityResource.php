<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CityResource\Pages;
use App\Filament\Resources\CityResource\RelationManagers;
use App\Models\City;
use App\Models\Province;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CityResource extends Resource
{
    protected static ?string $model = City::class;

    protected static ?string $navigationGroup = 'مدیریت ارسال';
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?int $navigationSort = 2;
    protected static ?string $modelLabel = 'شهر';
    protected static ?string $navigationLabel = 'شهر ها';
    protected static ?string $title = 'شهر ها';
    protected static ?string $pluralModelLabel  = 'شهر ها';
    protected static bool $shouldRegisterNavigation = false;
    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Select::make('province_id')
                    ->options(
                        function () {
                            return Province::all()->pluck('title', 'id');
                        }
                    )
                    ->required()
                    ->searchable()
                    ->preload()
                    ->label('نام استان'),


                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(100)
                    ->label('نام شهر'),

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
                Tables\Columns\TextColumn::make('province.title')
                    ->searchable()
                    ->label('نام استان'),

                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->label('نام استان'),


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
            'index' => Pages\ListCities::route('/'),
            'create' => Pages\CreateCity::route('/create'),
            'edit' => Pages\EditCity::route('/{record}/edit'),
        ];
    }
}
