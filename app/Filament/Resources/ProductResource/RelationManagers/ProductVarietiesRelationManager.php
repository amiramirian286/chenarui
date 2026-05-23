<?php

namespace App\Filament\Resources\ProductResource\RelationManagers;

use App\Models\Category;
use App\Models\ProductVarietyDetail;
use App\Models\Variety;
use App\Models\VarietyDetail;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Notifications\Notification;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;

class ProductVarietiesRelationManager extends RelationManager
{
    protected static string $relationship = 'product_varieties';
    protected static ?string $navigationLabel = 'تنوع‌های خدمت';
    protected static ?string $title = 'تنوع‌های خدمت';
    protected static ?string $modelLabel = 'تنوع خدمت';
    protected static ?string $pluralModelLabel = 'تنوع‌های خدمت';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('variety_id')->options(
                    function () {
                        return Variety::all()->pluck('title', 'id');
                    }
                )
                    ->rules(
                        function ($get, $record, $livewire) {
                            $productId = $livewire->ownerRecord->id; // get parent product safely
                            return [
                                Rule::unique('product_varieties', 'variety_id')
                                    ->where('product_id', $productId)
                                    ->ignore($record?->id),
                            ];
                        }
                    )
                    ->searchable()
                    ->disabledOn('edit')
                    ->required()
                    ->label('تنوع'),
                Forms\Components\TextInput::make('sort')
                    ->numeric()
                    ->default(0)
                    ->minValue(0)
                    ->label('ترتیب نمایش'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                Tables\Columns\TextColumn::make('variety.title')->label('تنوع'),
                Tables\Columns\TextColumn::make('sort')->sortable()->label('ترتیب نمایش'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
//                    ->before(function (\Filament\Tables\Actions\CreateAction $action) {
//                        $product = $action->getLivewire()->ownerRecord;
//
//                        if ($product->product_variants()->exists()) {
//                            Notification::make()
//                                ->title('ابتدا باید تمام قیمت گذاری‌های خدمت حذف شوند.')
//                                ->danger()
//                                ->send();
//
//                            throw \Illuminate\Validation\ValidationException::withMessages([]);
//                        }
//                    })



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
                        if ($record->product->product_variants()->exists()) {
                            Notification::make()
                                ->title('ابتدا باید تمام قیمت گذاری‌های خدمت حذف شوند.')
                                ->danger()
                                ->send();

                            throw ValidationException::withMessages([]);
                        }

                        $varietyDetailIds = VarietyDetail::where('variety_id', $record->variety_id)->pluck('id');

                        ProductVarietyDetail::where('product_id', $record->product_id)
                            ->whereIn('variety_detail_id', $varietyDetailIds)
                            ->delete();
                    })
                ,
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
//                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
