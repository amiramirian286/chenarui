<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PortfolioResource\Pages;
use App\Filament\Resources\PortfolioResource\RelationManagers;
use App\Filament\Resources\PortfolioResource\RelationManagers\PortfolioGalleriesRelationManager;
use App\Models\Category;
use App\Models\Portfolio;
use App\Models\PortfolioCategory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PortfolioResource extends Resource
{
    protected static ?string $model = Portfolio::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'مدیریت مشتریان'; 
    protected static ?string $navigationLabel = 'نمونه کار';
    protected static ?string $title = 'نمونه کار';
    protected static ?string $modelLabel = 'نمونه کار';
    protected static ?string $pluralModelLabel  = 'نمونه کار';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(191)
                    ->label('عنوان')
                ,
                Forms\Components\TextInput::make('link')
                    ->label('لینک')
                    ->required()
                    ->maxLength(191),
                Forms\Components\TextInput::make('application_link')
                    ->label('لینک دانلود اپلیکیشن درصورت وجود')
                    ->maxLength(191),
                Forms\Components\FileUpload::make('image_path')
                    ->image()
                    ->label('تصویر')
                    ->required(),
                Forms\Components\Select::make('portfolio_category_id')
                    ->options(
                        function () {
                            return PortfolioCategory::all()->pluck('title', 'id');
                        }
                    )
                    ->required()
                    ->searchable()
                    ->preload()
                    ->label('دسته بندی'),
                Forms\Components\Textarea::make('short_descriptions')
                    ->label('توضیحات کوتاه پروژه')
                    ->columnSpanFull(),
                Forms\Components\RichEditor::make('descriptions')
                    ->label('توضیحات پروژه')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('goal')
                    ->label('هدف پروژه')
                    ->maxLength(191),
                Forms\Components\TextInput::make('technical_info')
                    ->label('تکنولوژی و ابزار')
                    ->maxLength(191),
                Forms\Components\TextInput::make('customer_name')
                    ->label('نام مشتری')
                    ->maxLength(191),
                Forms\Components\Textarea::make('customer_service')
                    ->label('خدمات مشتری')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('عنوان')
                    ->searchable(),
                Tables\Columns\TextColumn::make('link')
                    ->label('لینک')
                    ->searchable(),
                Tables\Columns\TextColumn::make('application_link')
                    ->label('لینک دانلود اپلیکیشن درصورت وجود')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('image_path')
                    ->label('تصویر')
                ,
                Tables\Columns\TextColumn::make('created_at')
                    ->jalaliDateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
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
            PortfolioGalleriesRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPortfolios::route('/'),
            'create' => Pages\CreatePortfolio::route('/create'),
            'edit' => Pages\EditPortfolio::route('/{record}/edit'),
        ];
    }
}
