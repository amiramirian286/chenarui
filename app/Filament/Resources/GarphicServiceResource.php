<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GarphicServiceResource\Pages;
use App\Filament\Resources\GarphicServiceResource\RelationManagers;
use App\Filament\Resources\GarphicServiceResource\RelationManagers\FeaturesRelationManager;
use App\Models\GarphicService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class GarphicServiceResource extends Resource
{
    protected static ?string $model = GarphicService::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'مدیریت خدمات';
    protected static ?string $navigationLabel = 'خدمات طراحی UI/UX';
    protected static ?int $navigationSort = 2;
    protected static ?string $title = 'طراحی UI/UX';
    protected static ?string $modelLabel = 'طراحی UI/UX';
    protected static ?string $pluralModelLabel = 'طراحی UI/UX';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('main_banner')
                    ->image()
                    ->label('بنر اصلی'),
                Forms\Components\FileUpload::make('second_banner')
                    ->label('بنر دوم')
                    ->image(),
                Forms\Components\FileUpload::make('third_banner')
                    ->label('بنر سوم')
                    ->image(),
                Forms\Components\FileUpload::make('fourth_banner')
                    ->label('بنر چهارم')
                    ->image(),
                Forms\Components\Textarea::make('meta')
                    ->label('متا')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('main_banner')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('second_banner')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('third_banner')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('fourth_banner')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->jalaliDateTime()
                    ->label('تاریخ ایجاد')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('تاریخ بروزرسانی')
                    ->jalaliDateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            FeaturesRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGarphicServices::route('/'),
            'create' => Pages\CreateGarphicService::route('/create'),
            'edit' => Pages\EditGarphicService::route('/{record}/edit'),
        ];
    }
}
