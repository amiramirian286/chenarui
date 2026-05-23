<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WebProductResource\Pages;
use App\Filament\Resources\WebProductResource\RelationManagers;
use App\Filament\Resources\WebProductResource\RelationManagers\GalleriesRelationManager;
use App\Models\Category;
use App\Models\WebProduct;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Malzariey\FilamentLexicalEditor\FilamentLexicalEditor;

class WebProductResource extends Resource
{
    protected static ?string $model = WebProduct::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'مدیریت فروشگاه';
    protected static ?string $navigationLabel = 'مدیریت سایت آماده';
    protected static ?int $navigationSort = 2;
    protected static ?string $title = 'مدیریت سایت آماده';
    protected static ?string $modelLabel = 'مدیریت سایت آماده';
    protected static ?string $pluralModelLabel = 'مدیریت سایت آماده';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('عنوان')
                    ->required()
                    ->maxLength(191),
                Forms\Components\FileUpload::make('image_path')
                    ->label('تصویر')
                    ->image()
                    ->required(),
                Forms\Components\TextInput::make('price')
                    ->label('مبلغ')
                    ->required()
                    ->numeric()
                    ->maxLength(191),
                Forms\Components\RichEditor::make('short_des')
                    ->label('توضیح کوتاه')
                    ->columnSpanFull(),
                FilamentLexicalEditor::make('des')
                    ->label('توضیحات کامل')
                    ->columnSpanFull(),
                Forms\Components\Select::make('category_id')
                    ->options(
                        function () {
                            return Category::all()->pluck('title', 'id');
                        }
                    )
                    ->required()
                    ->searchable()
                    ->preload()
                    ->label('دسته بندی'),
                Forms\Components\RichEditor::make('steps_des')
                    ->label('مراحل')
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
                Tables\Columns\ImageColumn::make('image_path')
                    ->label('تصویر')
                ,
                Tables\Columns\TextColumn::make('price')
                    ->label('قیمت')
                    ->searchable(),
                Tables\Columns\TextColumn::make('category.title')
                    ->label('دسته بندی')

                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->jalaliDateTime()
                    ->sortable()
                    ->label('تاریخ ایجاد')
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
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            GalleriesRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWebProducts::route('/'),
            'create' => Pages\CreateWebProduct::route('/create'),
            'edit' => Pages\EditWebProduct::route('/{record}/edit'),
        ];
    }
}
