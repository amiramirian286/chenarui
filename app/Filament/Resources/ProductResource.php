<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlogResource\RelationManagers\TagsRelationManager;
use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Filament\Resources\ProductResource\RelationManagers\GalleriesRelationManager;
use App\Filament\Resources\ProductResource\RelationManagers\ProductCategoriesRelationManager;
use App\Filament\Resources\ProductResource\RelationManagers\ProductFeaturesRelationManager;
use App\Filament\Resources\ProductResource\RelationManagers\ProductVariantsRelationManager;
use App\Filament\Resources\ProductResource\RelationManagers\ProductVarietiesRelationManager;
use App\Filament\Resources\ProductResource\RelationManagers\ProductVarietyDetailsRelationManager;
use App\Filament\Resources\ProductResource\RelationManagers\ReviewsRelationManager;
use App\Filament\Resources\ProductResource\RelationManagers\VarietyDetailsRelationManager;
use App\Models\Product;
use App\Models\ProductVarietyDetail;
use App\Models\Variety;
use Filament\Forms;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Facades\FilamentIcon;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Notifications\Notification;
use App\Filament\Imports\ProductImporter;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ImportAction;



class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationGroup = 'مدیریت محصولات';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'محصولات';
    protected static ?int $navigationSort = 4;
    protected static ?string $title = 'محصول';
    protected static ?string $modelLabel = 'محصول';
    protected static ?string $pluralModelLabel = 'محصول';
    protected static bool $shouldRegisterNavigation = false;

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

                TextInput::make('code')->required()->label('کد محصول'),
                // TextInput::make('base_price')->required()->numeric()->minValue(0)->default(0)->label('قیمت پایه (پایین ترین قیمت محصول)'),
                // TextInput::make('base_stock')->required()->numeric()->minValue(0)->default(0)->label('موجودی پایه'),
                // TextInput::make('base_max_order')->required()->numeric()->minValue(1)->default(1)->label('سقف سفارش پایه'),
                // TextInput::make('discount_percent')->required()->numeric()->minValue(0)->maxValue(99)->default(0)->label('درصد تخفیف'),

                // Forms\Components\Select::make('variety_id')
                //     ->options(
                //         function () {
                //             return Variety::all()->pluck('title', 'id');
                //         }
                //     )
                //     ->required()
                //     ->searchable()
                //     ->preload()
                //     ->label('تنوع'),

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

                RichEditor::make('short_des')
                    ->required()
                    ->columnSpanFull()
                    ->label('توضیحات کوتاه'),

                // RichEditor::make('review')

                //     ->columnSpanFull()
                //     ->label('نقد و بررسی'),

                RichEditor::make('long_des')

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
                Tables\Columns\TextColumn::make('variety.title')->label('نوع')->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Action::make('duplicate')
                    ->label('کپی')
                    ->tooltip('ایجاد یک کپی از این محصوا')
                    ->action(function (Product $record) {

                        // 1. ساخت رکورد اصلی (کپی با حذف فیلدهای مشخص شده)
                        $newRecord = $record->replicate(['image_path', 'code']);
                        $newRecord->fa_name = $record->fa_name . ' (کپی)';
                        $newRecord->save(); // ذخیره رکورد جدید در دیتابیس
            
                        // ----------- 2. کپی کردن رابطه product_varieties ----------
                        // این رابطه از نوع hasMany است
                        foreach ($record->product_varieties as $item) {
                            $newItem = $item->replicate(); // کپی کردن آیتم رابطه
                            $newItem->product_id = $newRecord->id; // تنظیم foreign key به رکورد جدید
                            $newItem->save(); // ذخیره آیتم کپی شده
                        }

                        // ----------- 3. کپی کردن رابطه product_variety_details ----------
                        // این رابطه از نوع hasMany است
                        foreach ($record->product_variety_details as $item) {
                            $newItem = $item->replicate();
                            $newItem->product_id = $newRecord->id;
                            $newItem->save();
                        }

                        // ----------- 4. کپی کردن رابطه product_variants ----------
                        // این رابطه از نوع hasMany است
                        foreach ($record->product_variants as $item) {
                            $newItem = $item->replicate();
                            $newItem->product_id = $newRecord->id;
                            $newItem->save();
                        }

                        // ----------- 5. کپی کردن رابطه product_categories ----------
                        // این رابطه از نوع hasMany است (همانطور که تأیید کردید)
                        foreach ($record->product_categories as $item) {
                            $newItem = $item->replicate();
                            $newItem->product_id = $newRecord->id;
                            $newItem->save();
                        }

                        // ارسال نوتیفیکیشن موفقیت‌آمیز
                        Notification::make()
                            ->title('رکورد و تمام روابط مرتبط با موفقیت کپی شدند!')
                            ->success()
                            ->send();
                    })
                    ->icon(FilamentIcon::resolve('actions::copy-action') ?? 'heroicon-m-document-duplicate'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([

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
                // VarietyDetailsRelationManager::class,
            // ProductVarietiesRelationManager::class,
            // ProductVarietyDetailsRelationManager::class,
            // ProductVariantsRelationManager::class,
            ProductCategoriesRelationManager::class,
            TagsRelationManager::class,
            GalleriesRelationManager::class,
            // ReviewsRelationManager::class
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
