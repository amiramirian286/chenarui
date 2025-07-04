<?php

namespace App\Filament\Resources\ProductResource\RelationManagers;

use App\Models\ProductVarietyDetail;
use App\Models\VarietyDetail;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VarietyDetailsRelationManager extends RelationManager
{
    protected static string $relationship = 'product_variety_details';
    protected static ?string $title = 'مدیریت قیمت‌ها و تنوع';
    protected static ?string $modelLabel = 'تنوع جدید';
    protected static ?string $pluralModelLabel  = 'قیمت‌ها و تنوع';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Placeholder::make('variety_detail_id')
                    ->label('تنوع اصلی ')
                    ->content(
                        function ($livewire) {

                            return $livewire->ownerRecord->variety->title;
                        }
                    ),

                Forms\Components\Select::make('variety_detail_id')
                    ->required()

                    ->options(
                        function ($livewire) {

                            return VarietyDetail::where('variety_id', $livewire->ownerRecord->variety_id)->get()->pluck('title', 'id');
                        }
                    )
                    ->required()
                    ->searchable()
                    ->preload()
                    ->disabledOn('edit')
                    ->label('تنوع'),

                Forms\Components\TextInput::make('price')
                    ->label('قیمت')
                    ->required()
                    ->numeric()
                    ->suffix('تومان')
                    ->maxLength(255),

                Forms\Components\TextInput::make('discounted_price')
                    ->label('قیمت با تخفیف')
                    ->numeric()
                    ->suffix('تومان')
                    ->rule(fn(callable $get) => 'lt:' . $get('price')),

                Forms\Components\TextInput::make('stock')
                    ->label('موجودی')
                    ->required()
                    ->numeric()
                    ->maxLength(255),

                Forms\Components\TextInput::make('min')
                    ->label('حداقل سفارش')
                    ->required()
                    ->numeric()
                    ->maxLength(255)
                    ->rule(fn(callable $get) => 'lt:' . $get('max')),

                Forms\Components\TextInput::make('max')
                    ->label('حداکثر سفارش')
                    ->required()
                    ->numeric()
                    ->maxLength(255),

                Forms\Components\TextInput::make('sepid_id')
                    ->label('شناسه سپید')
                    ->required()
                    ->numeric()
                    ->maxLength(255),

                Forms\Components\TextInput::make('count')
                    ->label('تعداد در بسته')
                    ->required()
                    ->numeric()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('شناسه')->searchable(),
                Tables\Columns\TextColumn::make('variety_detail.title')->label('عنوان')->searchable(),
                Tables\Columns\TextColumn::make('price')->label('قیمت')->suffix(' تومان ')->numeric(),
                Tables\Columns\TextColumn::make('discounted_price')->label('قیمت با تخفیف')->suffix(' تومان ')->numeric(),
                Tables\Columns\TextColumn::make('stock')->label('موجودی'),
                Tables\Columns\TextColumn::make('min')->label('حداقل سفارش'),
                Tables\Columns\TextColumn::make('max')->label('حداکثر سفارش'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
               
                Tables\Actions\DeleteAction::make()->hidden(
                    function($record){
                        return $record->has_order();
                    }
                ),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('setStockToZero')
                        ->label('صفر کردن موجودی')
                        ->action(function ($records) {
                            ProductVarietyDetail::whereIn('id', $records->pluck('id'))->update(['stock' => 0]);
                        })
                        ->icon('heroicon-o-shopping-cart'),
                ]),
            ]);
    }


 
}
