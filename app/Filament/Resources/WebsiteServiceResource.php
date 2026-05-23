<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WebsiteServiceResource\Pages;
use App\Filament\Resources\WebsiteServiceResource\RelationManagers;
use App\Filament\Resources\WebsiteServiceResource\RelationManagers\CountersRelationManager;
use App\Filament\Resources\WebsiteServiceResource\RelationManagers\FeaturesRelationManager;
use App\Models\WebsiteService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WebsiteServiceResource extends Resource
{
    protected static ?string $model = WebsiteService::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'مدیریت خدمات';
    protected static ?string $navigationLabel = 'خدمات وبسایت';
    protected static ?int $navigationSort = 2;
    protected static ?string $title = 'وبسایت';
    protected static ?string $modelLabel = 'وبسایت';
    protected static ?string $pluralModelLabel = 'وبسایت';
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
                    ->label('متاتگ ها')

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('main_banner')
                    ->label('بنراول')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('second_banner')
                    ->label('بنر دوم')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('third_banner')
                    ->label('بنر سوم')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('fourth_banner')
                    ->label('بنر چهارم')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->jalaliDateTime()
                    ->label('تاریخ ایجاد')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->jalaliDateTime()
                    ->label('تاریخ بروزرسانی')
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
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            FeaturesRelationManager::class,
            CountersRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWebsiteServices::route('/'),
            'create' => Pages\CreateWebsiteService::route('/create'),
            'edit' => Pages\EditWebsiteService::route('/{record}/edit'),
        ];
    }
}
