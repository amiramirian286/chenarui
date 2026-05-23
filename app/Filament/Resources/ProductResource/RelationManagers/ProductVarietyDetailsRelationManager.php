<?php

namespace App\Filament\Resources\ProductResource\RelationManagers;

use App\Models\ProductVariety;
use App\Models\ProductVarietyDetail;
use App\Models\VarietyDetail;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Support\Exceptions\Halt;
use Filament\Notifications\Notification;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;

class ProductVarietyDetailsRelationManager extends RelationManager
{
    protected static string $relationship = 'product_variety_details';
    protected static ?string $navigationLabel = 'جزئیات تنوع';
    protected static ?string $title = 'جزئیات تنوع';
    protected static ?string $modelLabel = 'جزئیات تنوع';
    protected static ?string $pluralModelLabel = 'جزئیات تنوع';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('variety_detail_id')
                    ->label('جزئیات از هر تنوع')
                    ->options(function ($get, $record, $livewire) {
                        $productId = $livewire->ownerRecord->id;

                        if (!$productId) {
                            return [];
                        }

                        $allowedVarietyIds = ProductVariety::where('product_id', $productId)
                            ->pluck('variety_id');

                        return VarietyDetail::query()
                            ->whereIn('variety_id', $allowedVarietyIds)
                            ->get()
                            ->mapWithKeys(function ($detail) {
                                return [
                                    $detail->id => $detail->variety->title . ' | ' . $detail->title,
                                ];
                            });

                    })
                    ->searchable()
                    ->required()
                    ->rules(
                        function ($get, $record, $livewire) {
                            $productId = $livewire->ownerRecord->id; // get parent product safely
                            return [
                                Rule::unique('product_variety_details', 'variety_detail_id')
                                    ->where('product_id', $productId)
                                    ->ignore($record?->id),
                            ];
                        }

                    //     [
                    //     fn ($get, $record) => [
                    //         'unique:product_variety_details,variety_detail_id,'
                    //         . ($record?->id ?? 'NULL') . ',id,product_id,' . $get('../../id'),
                    //     ],
                    // ]
                    ),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                Tables\Columns\TextColumn::make('variety_detail.variety.title')->label('تنوع'),
                Tables\Columns\TextColumn::make('variety_detail.title')->label('مقدار'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->before(function ($livewire) {
                        $product = $livewire->ownerRecord;

                        if ($product->product_variants()->exists()) {
                            Notification::make()
                                ->title('ابتدا باید تمام قیمت گذاری‌های خدمت حذف شوند.')
                                ->danger()
                                ->send();
                            throw ValidationException::withMessages([]);
                        }
                    }),
            ])
            ->actions([
                Tables\Actions\DeleteAction::make()
                    ->before(function ($record) {
                        $product = $record->product;

                        if ($product->product_variants()->exists()) {
                            Notification::make()
                                ->title('ابتدا باید تمام قیمت گذاری‌های خدمت حذف شوند.')
                                ->danger()
                                ->send();
                            throw ValidationException::withMessages([]);
                        }
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
//                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
