<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PriceListResource\Pages;
use App\Filament\Resources\PriceListResource\RelationManagers;
use App\Filament\Resources\PriceListResource\RelationManagers\PriceListItemsRelationManager;
use App\Models\PriceList;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PriceListResource extends Resource
{
    protected static ?string $model = PriceList::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'مدیریت خدمات';
    protected static ?string $navigationLabel = 'تعرفه خدمات';
    protected static ?string $title = 'تعرفه خدمات';
    protected static ?string $modelLabel = 'تعرفه خدمات';
    protected static ?string $pluralModelLabel = 'تعرفه خدمات';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('عنوان')
                    ->required()
                    ->maxLength(191),
                Forms\Components\TextInput::make('tag_label')
                    ->label('تگ')
                    ->helperText('مثلا استاندارد، اقتصادی و ...')
                    ->required()
                    ->maxLength(191),
                Forms\Components\ColorPicker::make('tag_label_color')
                    ->required()
                    ->label('کد رنگ زمینه تگ'),
                Forms\Components\TextInput::make('sub_title')
                    ->label('زیر عنوان')
                    ->helperText('مثلا سایت کامل')
                    ->required()
                    ->maxLength(191),
                Forms\Components\TextInput::make('base_price')
                    ->required()
                    ->numeric()
                    ->helperText('رو به روی این عدد، میلیون تومان قرار میگیره')
                    ->label('قیمت پایه'),
                Forms\Components\Select::make('type')
                    ->options([
                        'web' => 'وبسایت کدنویسی',
                        'wordpress' => 'سایت وردپرسی',
                        'application' => 'اپلیکیشن',
                        'seo' => 'سئو',
                    ])
                    ->label('نوع')

                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('عنوان')
                    ->searchable(),

                Tables\Columns\TextColumn::make('base_price')
                    ->label('قیمت پایه')
                    ->searchable(),
                Tables\Columns\TextColumn::make('type')
                    ->formatStateUsing(function ($state) {
                        return [
                            'web' => 'وبسایت کدنویسی',
                            'wordpress' => 'سایت وردپرسی',
                            'application' => 'اپلیکیشن',
                            'seo' => 'سئو',
                        ][$state] ?? 'نامشخص';
                    })
                    ->label('نوع')
                ,
                Tables\Columns\TextColumn::make('created_at')
                    ->jalaliDateTime()
                    ->label('تاریخ ایجاد')
                    ->sortable()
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
            PriceListItemsRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPriceLists::route('/'),
            'create' => Pages\CreatePriceList::route('/create'),
            'edit' => Pages\EditPriceList::route('/{record}/edit'),
        ];
    }
}
