<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlogResource\RelationManagers\TagsRelationManager;
use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Filament\Resources\ProductResource\RelationManagers\GalleriesRelationManager;
use App\Filament\Resources\ProductResource\RelationManagers\ProductCategoriesRelationManager;
use App\Filament\Resources\ProductResource\RelationManagers\ProductFeaturesRelationManager;
use App\Filament\Resources\ProductResource\RelationManagers\ReviewsRelationManager;
use App\Filament\Resources\ProductResource\RelationManagers\VarietyDetailsRelationManager;
use App\Models\Brand;
use App\Models\Product;
use App\Models\ProductVarietyDetail;
use App\Models\Variety;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

use App\Filament\Imports\ProductImporter;
use Filament\Actions\Action;
use Filament\Tables\Actions\ImportAction;
use Mohamedsabil83\FilamentFormsTinyeditor\Components\TinyEditor;


class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationGroup = 'مدیریت فروشگاه';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'محصولات';
    protected static ?int $navigationSort = 4;
    protected static ?string $title = 'محصول';
    protected static ?string $modelLabel = 'محصول';
    protected static ?string $pluralModelLabel  = 'محصول';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('fa_name')
                    ->required()
                    ->maxLength(100)
                    ->label('نام فارسی محصول'),

                Forms\Components\TextInput::make('en_name')
                    ->required()
                    ->maxLength(100)
                    ->label('نام انگلیسی محصول'),

                Forms\Components\TextInput::make('expire_date')
                    ->required()
                    // ->mask('9999/99/99')
                    ->label('تاریخ انقضا'),


                    // Forms\Components\DatePicker::make('moderated_at')
                    // ->jalali(),



                Forms\Components\Select::make('brand_id')
                    ->options(
                        function () {
                            return Brand::all()->pluck('title', 'id');
                        }
                    )
                    ->required()
                    ->searchable()
                    ->preload()
                    ->label('برند'),

                Forms\Components\Select::make('variety_id')
                    ->options(
                        function () {
                            return Variety::all()->pluck('title', 'id');
                        }
                    )
                    ->required()
                    ->searchable()
                    ->preload()
                    // ->disabledOn('edit')
                    ->label('تنوع'),

                Forms\Components\FileUpload::make('image_path')
                    ->directory('blog')
                    ->image()
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(2048)
                    ->required()
                    ->label('تصویر اصلی'),

                Forms\Components\FileUpload::make('audio_path')
                    ->directory('blog')
                    ->acceptedFileTypes(['audio/ogg', 'audio/mpeg'])
                    ->maxSize(10240)
                    ->downloadable()
                    ->openable()
                    ->label('توضیحات صوتی'),

                Forms\Components\FileUpload::make('video_path')
                    ->directory('blog')
                    ->acceptedFileTypes(['video/mp4', 'video/mov', 'video/avi'])
                    ->maxSize(10240)
                    ->label('ویدیو'),

                Forms\Components\FileUpload::make('document_path')
                    ->directory('workout')
                    ->acceptedFileTypes(['application/pdf'])
                    ->maxSize(1024)
                    ->nullable()
                    ->downloadable()
                    ->openable()
                    ->label('فایل PDF'),

                TinyEditor::make('short_des')
                    ->required()
                    ->columnSpanFull()
                    ->label('توضیحات کوتاه'),

                TinyEditor::make('review')

                    ->columnSpanFull()
                    ->label('نقد و بررسی'),

                TinyEditor::make('long_des')

                    ->columnSpanFull()
                    ->label('توضیحات'),

                Forms\Components\Textarea::make('meta')
                    ->columnSpanFull()
                    ->label('متا تگ ها'),

                // Forms\Components\ToggleButtons::make('is_special')
                //     ->options([
                //         'fa' => 'بله',
                //         'en' => 'خیر'
                //     ])
                //     ->inline()
                //     ->live()
                //     ->default('fa')
                //     ->label('نمایش در بخش محصولات ویژه'),


                // Forms\Components\ToggleButtons::make('lang')
                //     ->options([
                //         'fa' => 'فارسی',
                //         'en' => 'انگلیسی'
                //     ])
                //     ->inline()
                //     ->live()
                //     ->default('fa')
                //     ->label('زبان'),‌

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('شناسه محصول')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('fa_name')->label('نام فارسی')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('en_name')->label('نام انگلیسی')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('expire_date')->label('تاریخ انقضا')->sortable(),
                Tables\Columns\TextColumn::make('brand.title')->label('برند')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('variety.title')->label('نوع')->sortable(),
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

                    Tables\Actions\BulkAction::make('setStockToZero')
                        ->label('صفر کردن موجودی')
                        ->action(function ($records) {
                            foreach ($records as $product) {
                                ProductVarietyDetail::where('product_id', $product->id)->update(['stock' => 0]);
                            }
                        })
                        ->icon('heroicon-o-shopping-cart'),
                ]),
            ]);
    }



    public static function getRelations(): array
    {
        return [
            VarietyDetailsRelationManager::class,
            ProductFeaturesRelationManager::class,
            ProductCategoriesRelationManager::class,
            TagsRelationManager::class,
            GalleriesRelationManager::class,
            ReviewsRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
