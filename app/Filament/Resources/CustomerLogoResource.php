<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomerLogoResource\Pages;
use App\Filament\Resources\CustomerLogoResource\RelationManagers;
use App\Models\CustomerLogo;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CustomerLogoResource extends Resource
{
    protected static ?string $model = CustomerLogo::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'مدیریت مشتریان';
    protected static ?int $navigationSort = 6;
    protected static ?string $navigationLabel = 'لوگوی مشتریان چنارخیام';
    protected static ?string $title = 'لوگوی مشتریان چنارخیام';
    protected static ?string $modelLabel = 'لوگوی مشتریان چنارخیام';
    protected static ?string $pluralModelLabel  = 'لوگوی مشتریان چنارخیام';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('image_path')
                    ->image()
                    ->required()
                    ->directory('customer_logos')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(2048) // حداکثر حجم 2MB
                    ->label('تصویر'),
                Forms\Components\TextInput::make('web_linke')
                    ->maxLength(191)
                    ->label('آدرس وب سایت درصورت وجود'),
                Forms\Components\TextInput::make('image_alt')
                    ->maxLength(191)
                    ->label('Alt عکس'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image_path')
                    ->label('تصویر'),
                Tables\Columns\TextColumn::make('created_at')
                    ->jalaliDateTime()
                    ->sortable()
                    ->label('تاریخ ایجاد')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->jalaliDateTime()
                    ->sortable()
                    ->label('تاریخ بروزرسانی')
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCustomerLogos::route('/'),
            'create' => Pages\CreateCustomerLogo::route('/create'),
            'edit' => Pages\EditCustomerLogo::route('/{record}/edit'),
        ];
    }
}
