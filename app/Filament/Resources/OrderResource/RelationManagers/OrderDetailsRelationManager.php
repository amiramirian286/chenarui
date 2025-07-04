<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OrderDetailsRelationManager extends RelationManager
{
    protected static string $relationship = 'order_details';
    protected static ?string $title = 'جزئیات سفارش';
    // protected static ?string $modelLabel = 'آیتم جدید';
    protected static ?string $pluralModelLabel  = 'جزئیات سفارش';
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('price')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            // ->recordTitleAttribute('price')
            ->columns([
                Tables\Columns\TextColumn::make('product.fa_name')->label('نام فارسی محصول'),
                Tables\Columns\TextColumn::make('product.en_name')->label('نام انگلیسی محصول'),
                Tables\Columns\TextColumn::make('product.id')->label('شناسه محصول'),
                Tables\Columns\TextColumn::make('variety_detail.variety.title')->label('تنوع محصول'),
                Tables\Columns\TextColumn::make('variety_detail.title')->label('جزئيات تنوع انتخابی'),
                Tables\Columns\TextColumn::make('quantity')->label('تعداد'),
                Tables\Columns\TextColumn::make('price')->numeric()->label('مبلغ اصلی')->searchable()
                    ->getStateUsing(function ($record) {
                        $quantity = $record->quantity ?? 1; 
                        return $record->price / $quantity;
                    })->suffix(' تومان '),
                Tables\Columns\TextColumn::make('discounted_price')->numeric()->label('مبلغ با احتساب تخفیف')
                    ->getStateUsing(function ($record) {
                        $quantity = $record->quantity ?? 1; 
                        return $record->discounted_price / $quantity;
                    })->suffix(' تومان '),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                // Tables\Actions\ViewAction::make(),
                // Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }


    public function canCreate(): bool
    {
        return false;
    }
}
