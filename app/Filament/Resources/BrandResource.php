<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BrandResource\Pages;
use App\Filament\Resources\BrandResource\RelationManagers;
use App\Models\Brand;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BrandResource extends Resource
{
    protected static ?string $model = Brand::class;

    protected static ?string $navigationGroup = 'مدیریت فروشگاه';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'برند‌ها';
    protected static ?int $navigationSort = 1;
    protected static ?string $title = 'مدیریت برند‌ها';
    protected static ?string $modelLabel = 'برند';
    protected static ?string $pluralModelLabel  = 'برند‌ها';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                    
                Forms\Components\TextInput::make('title')
                    ->label('عنوان')
                    ->required(),

                Forms\Components\FileUpload::make('image_path')
                    ->label('تصویر')
                    ->directory('banners')
                    ->image()
                    ->required(),

                // Forms\Components\TextInput::make('link')
                //     ->label('لینک')
                //     ->url()
                //     ->nullable(),

                Forms\Components\Toggle::make('show_home')
                    ->label('نمایش در صفحه اصلی')
                    ->default(false),

                // Forms\Components\Select::make('lang')
                //     ->label('زبان')
                //     ->options([
                //         'en' => 'English',
                //         'fa' => 'فارسی',
                //     ])
                //     ->default('en'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->columns([
                Tables\Columns\TextColumn::make('sort')->label('ترتیب')->sortable(),
                Tables\Columns\TextColumn::make('id')->label('شناسه')->sortable(),
                Tables\Columns\TextColumn::make('title')->label('عنوان')->searchable(),
                Tables\Columns\ImageColumn::make('image_path')->label('تصویر'),
                Tables\Columns\TextColumn::make('link')->label('لینک')->limit(30),
                Tables\Columns\IconColumn::make('show_home')->label('نمایش در صفحه اصلی')->boolean(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                  Tables\Filters\Filter::make('show_home')
                    ->label('نمایش در صفحه‌اصلی')
                    ->query(fn(Builder $query): Builder => $query->where('show_home', '1')),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make()->hidden(
                    function($record){
                        return $record->has_products();
                    }
                )
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

public static function query(Query $query): Query
{
    return parent::query($query)->withoutGlobalScope('ordered')->orderBy('id', 'desc');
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
            'index' => Pages\ListBrands::route('/'),
            'create' => Pages\CreateBrand::route('/create'),
            'edit' => Pages\EditBrand::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->ordered();
    }
}
