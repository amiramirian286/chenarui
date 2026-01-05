<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryBannerResource\Pages;
use App\Filament\Resources\CategoryBannerResource\RelationManagers;
use App\Models\CategoryBanner;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CategoryBannerResource extends Resource
{
    protected static ?string $model = CategoryBanner::class;

    protected static ?string $navigationGroup = 'مدیریت محتوا';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'بنر ها';
    protected static ?int $navigationSort = 4;
    protected static ?string $title = 'بنر ها';
    protected static ?string $modelLabel = 'بنر';
    protected static ?string $pluralModelLabel  = 'بنر ها';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('image_path')
                    ->image()
                    ->required()
                    ->label('تصویر'),
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(191)
                    ->label('عنوان'),
                Forms\Components\TextInput::make('alt')
                    ->maxLength(191)
                    ->default(null)
                    ->label('توضیحات alt'),
                Forms\Components\TextInput::make('link')
                    ->maxLength(191)
                    ->default(null)
                    ->label('لینک'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image_path')
                ->label('تصویر'),
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->label('عنوان'),
                Tables\Columns\TextColumn::make('alt')
                    ->searchable()
                    ->label('توضیحات alt'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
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
            'index' => Pages\ListCategoryBanners::route('/'),
            'create' => Pages\CreateCategoryBanner::route('/create'),
            'edit' => Pages\EditCategoryBanner::route('/{record}/edit'),
        ];
    }
}
