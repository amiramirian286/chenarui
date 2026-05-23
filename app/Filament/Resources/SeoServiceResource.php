<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SeoServiceResource\Pages;
use App\Filament\Resources\SeoServiceResource\RelationManagers;
use App\Filament\Resources\SeoServiceResource\RelationManagers\FeaturesRelationManager;
use App\Models\SeoService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SeoServiceResource extends Resource
{
    protected static ?string $model = SeoService::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'مدیریت خدمات';
    protected static ?string $navigationLabel = 'خدمات سئو';
    protected static ?int $navigationSort = 2;
    protected static ?string $title = 'سئو';
    protected static ?string $modelLabel = 'سئو';
    protected static ?string $pluralModelLabel = 'سئو';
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
                    ->label('بنر اصلی')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('second_banner')
                    ->label('بنر دوم')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('third_banner')
                    ->label('بنر سوم')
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
            'index' => Pages\ListSeoServices::route('/'),
            'create' => Pages\CreateSeoService::route('/create'),
            'edit' => Pages\EditSeoService::route('/{record}/edit'),
        ];
    }
}
