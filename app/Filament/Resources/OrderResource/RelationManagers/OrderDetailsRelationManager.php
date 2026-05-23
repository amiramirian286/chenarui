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
                Tables\Columns\TextColumn::make('product_name')->label('نام خدمت'),
                Tables\Columns\TextColumn::make('product_id')->label('شناسه خدمت'),
                Tables\Columns\TextColumn::make('variant_summary')->label('مشخصات تنوع انتخابی'),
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
