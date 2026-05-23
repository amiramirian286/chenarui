<?php

namespace App\Filament\Resources\ProductResource\RelationManagers;

use App\Models\Category;
use App\Models\ProductVariantDetail;
use App\Models\ProductVarietyDetail;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductVariantsRelationManager extends RelationManager
{
    protected static string $relationship = 'product_variants';
    protected static ?string $navigationLabel = 'ترکیب‌های قابل خرید';
    protected static ?string $title = 'ترکیب‌های قابل خرید';
    protected static ?string $modelLabel = 'ترکیب قابل خرید';
    protected static ?string $pluralModelLabel = 'ترکیب‌های قابل خرید';

    public function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\TextInput::make('price')
                    ->label('قیمت')
                    ->columnSpanFull()
                    ->numeric()
                    ->minValue(1000)
                    ->required(),

                Forms\Components\TextInput::make('stock')
                    ->label('موجودی')
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->required(),

                Forms\Components\TextInput::make('max_order')
                    ->label('حداکثر تعداد سفارش')
                    ->numeric()
                    ->minValue(1)
                    ->default(1)
                    ->required(),

                Forms\Components\Repeater::make('product_variant_details')
                    ->relationship('product_variant_details')
                    ->label('جزئیات تنوع')
                    ->disabled(fn($get, $record) => $record?->exists ?? false)
                    ->minItems(1)
                    ->columnSpanFull()
                    ->schema([
                        Forms\Components\Select::make('product_variety_detail_id')
                            ->columnSpanFull()
                            ->label('انتخاب')
                            ->options(
                                function ($livewire) {
                                    $product = $livewire->ownerRecord;
                                    $options = [];
                                    foreach ($product->product_variety_details as $detail) {
                                        $options[$detail->id] = $detail->variety_detail->title; // access related title
                                    }

                                    return $options;
                                }
                            )

                            ->required()
                            ->distinct()
                            ->searchable(),
                    ])
                    ->minItems(fn($livewire) => $livewire->ownerRecord->product_varieties->count())
                    ->maxItems(fn($livewire) => $livewire->ownerRecord->product_varieties->count())
                    ->default(function ($livewire) {
                        $product = $livewire->ownerRecord;

                        return $product->product_varieties->map(fn($variety) => [
                            'product_variety_detail_id' => null, // start empty
                        ])->toArray();
                    })
                    ->addable(false)
                    ->deletable(false)

                ,
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordUrl(null)
            ->recordTitleAttribute('id')
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('شناسه'),
                Tables\Columns\TextColumn::make('price')->sortable()->label('قیمت'),
                Tables\Columns\TextColumn::make('stock')->sortable()->label('موجودی'),
                Tables\Columns\TextColumn::make('max_order')->label('حداکثر تعداد سفارش'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->after(function (array $data, $record) {
                        //                        dd($record, $data['product_variant_details']);
                        foreach ($data['product_variant_details'] as $detail) {
                            $product_variant_detail = new ProductVariantDetail();
                            $product_variant_detail->product_variant_id = $record->id;
                            $product_variant_detail->product_variety_detail_id = $detail['product_variety_detail_id'];
                            $product_variant_detail->save();
                        }
                        return $data;
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->before(function ($record) {
                        $record->product_variant_details()->delete();
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->before(function ($records) {
                            foreach ($records as $record) {
                                $record->product_variant_details()->delete();
                            }
                        }),
                ]),
            ]);
    }
}
