<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ApplicationServiceResource\Pages;
use App\Filament\Resources\ApplicationServiceResource\RelationManagers;
use App\Filament\Resources\ApplicationServiceResource\RelationManagers\FeaturesRelationManager;
use App\Filament\Resources\ApplicationServiceResource\RelationManagers\MockupsRelationManager;
use App\Models\ApplicationService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ApplicationServiceResource extends Resource
{
    protected static ?string $model = ApplicationService::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'مدیریت خدمات';
    protected static ?string $navigationLabel = 'خدمات اپلیکیشن';
    protected static ?int $navigationSort = 2;
    protected static ?string $title = 'اپلیکیشن';
    protected static ?string $modelLabel = 'اپلیکیشن';
    protected static ?string $pluralModelLabel = 'اپلیکیشن';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('main_banner')
                    ->label('بنر اصلی')
                    ->image(),
                Forms\Components\FileUpload::make('second_banner')
                    ->label('بنر دوم')
                    ->image(),
                Forms\Components\FileUpload::make('third_banner')
                    ->label('بنر سوم')
                    ->image(),
                Forms\Components\FileUpload::make('mockup')
                    ->label('موکاپ اصلی')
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
                    ->label('بنر اصلی')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('second_banner')
                    ->label('بنر دوم')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('third_banner')
                    ->label('بنر سوم')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('mockup')
                    ->label('موکاپ اصلی')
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
            MockupsRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListApplicationServices::route('/'),
            'create' => Pages\CreateApplicationService::route('/create'),
            'edit' => Pages\EditApplicationService::route('/{record}/edit'),
        ];
    }
}
