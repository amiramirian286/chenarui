<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Filament\Resources\CategoryResource\RelationManagers;
use App\Filament\Resources\CategoryResource\RelationManagers\CategoryRelationManager;
use App\Models\Category;
use App\Models\ProductCategory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\DB;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationGroup = 'مدیریت خدمات';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'دسته‌بندی‌ها';
    protected static ?int $navigationSort = 2;
    protected static ?string $title = 'دسته‌بندی';
    protected static ?string $modelLabel = 'دسته‌بندی';
    protected static ?string $pluralModelLabel  = 'دسته‌بندی';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('نام دسته‌بندی')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Select::make('parent_id')
                    ->label('دسته‌بندی والد')
                    ->relationship('parent', 'title')
                    ->searchable()
                    ->preload()
                    ->nullable(),

                // Forms\Components\FileUpload::make('image_path')
                //     ->label('تصویر دسته‌بندی')
                //     ->directory('category')
                //     ->image()
                //     ->maxSize(2048) // حداکثر حجم 2MB
                //     ->required(),

                // Forms\Components\ToggleButtons::make('has_subcategory')
                //     ->label('دارای زیرمجموعه؟')
                //     ->options([
                //         0 => '❌ ندارد',
                //         1 => '✅ دارد',
                //     ])
                //     ->inline()
                //     ->required(),
                // Forms\Components\ToggleButtons::make('show_home')
                //     ->label('در صفحه اول نمایش داده')
                //     ->options([
                //         0 => '❌ نشود',
                //         1 => '✅ بشود',
                //     ])
                //     ->inline()
                //     ->required(),
                // Forms\Components\ToggleButtons::make('show_menu')
                //     ->label('در منو نمایش داده')
                //     ->options([
                //         0 => '❌ نشود',
                //         1 => '✅ بشود',
                //     ])
                //     ->inline()
                //     ->required(),



                // Forms\Components\ToggleButtons::make('lang')
                //     ->options([
                //         'fa' => 'فارسی',
                //         'en' => 'انگلیسی'
                //     ])
                //     ->inline()
                //     ->live()
                //     ->default('fa')
                //     ->label('زبان'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            // ->query(Category::query()->whereNull('parent_id')) // فقط دسته‌های اصلی
            ->reorderable('sort')
            ->columns([
                Tables\Columns\TextColumn::make('sort')
                    ->label('ترتیب')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextInputColumn::make('sort2')
                    ->label('ترتیب اسلایدر')
                    ->sortable(),

                Tables\Columns\TextColumn::make('id')
                    ->label('شناسه')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('title')
                    ->label('نام دسته‌بندی')
                    ->searchable()
                    ->sortable(),

                // Tables\Columns\TextColumn::make('parent.title')
                //     ->label('دسته‌بندی والد')
                //     ->sortable()
                //     ->default('—'),

                // Tables\Columns\ImageColumn::make('image_path')
                //     ->label('تصویر')
                //     ->size(50),

                // Tables\Columns\BadgeColumn::make('has_subcategory')
                //     ->label('نوع دسته‌بندی')
                //     ->formatStateUsing(function ($state) {
                //         return [
                //             0 => 'دارای خدمت',
                //             1 => 'دارای زیردسته',
                //         ][$state] ?? 'ناشناس';
                //     })
                //     ->colors([
                //         0 => 'primary',
                //         1 => 'info',
                //     ]),

                // Tables\Columns\BadgeColumn::make('lang')
                //     ->label('زبان')
                //     ->enum([
                //         'en' => '🇺🇸 انگلیسی',
                //         'fa' => '🇮🇷 فارسی',
                //     ])
                //     ->colors([
                //         'en' => 'blue',
                //         'fa' => 'red',
                //     ]),

                // Tables\Columns\ToggleColumn::make('show_home')->label('نمایش در اسلایدر صفحه اول'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ ایجاد')
                    ->sortable()
                    ->jalaliDate(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('parent')
                    ->label('دسته‌بندی والد')
                    ->relationship('parent', 'title')
                    ->searchable()
                    ->preload(),

                Tables\Filters\Filter::make('parent_id')
                    ->label('دسته‌بندی والد')
                    ->query(fn(Builder $query): Builder => $query->whereNull('parent_id'))
                    ,
                    
                Tables\Filters\Filter::make('show_home')
                    ->label('نمایش در اسلایدر صفحه اول')
                    ->query(fn(Builder $query): Builder => $query->where('show_home', 1))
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
        return  [CategoryRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->ordered();
    }


}
