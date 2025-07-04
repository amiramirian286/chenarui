<?php

namespace App\Filament\Resources\ProductResource\RelationManagers;

use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductCategoriesRelationManager extends RelationManager
{
    protected static string $relationship = 'product_categories';
    protected static ?string $title = 'مدیریت دسته‌بندی‌ها';
    protected static ?string $modelLabel = 'دسته‌بندی جدید';
    protected static ?string $pluralModelLabel  = 'دسته‌بندی‌ها';


    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('category_id')
                    ->options(
                        function ($livewire) {
                            return Category::where('has_subcategory', 0)->get()->pluck('title', 'id');
                        }
                    )
                    ->required()
                    ->searchable()
                    ->preload()
                    ->label('دسته‌بندی'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            // ->recordTitleAttribute('category_id')
            ->columns([
                Tables\Columns\TextColumn::make('category.title')->label('عنوان دسته بندی')->searchable()->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
