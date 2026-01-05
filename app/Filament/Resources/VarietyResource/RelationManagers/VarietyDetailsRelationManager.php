<?php

namespace App\Filament\Resources\VarietyResource\RelationManagers;

use App\Models\ProductVarietyDetail;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Livewire\Component as Livewire;
use phpDocumentor\Reflection\Types\Null_;

class VarietyDetailsRelationManager extends RelationManager
{
    protected static string $relationship = 'variety_details';
    protected static ?string $title = 'مدیریت گزینه‌ها';
    protected static ?string $modelLabel = 'آیتم جدید';
    protected static ?string $pluralModelLabel  = 'گزینه‌ها';
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('نام آیتم')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('price')
                    ->label('قیمت (تومان)')
                    ->numeric(),
                Forms\Components\TextInput::make('color_code')
                    ->label('کد رنگ')
                    ->required()
                    ->maxLength(255)
                    ->type('color')
                    ->hidden(function($livewire){
                        if($livewire->ownerRecord->have_color == 0){
                            return true;
                        }else{
                            return false;
                        }
                    }),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            // ->recordTitleAttribute('title')
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('نام آیتم'),
                Tables\Columns\TextColumn::make('price')
                    ->default('--')
                    ->label('قیمت (تومان)'),
                Tables\Columns\TextColumn::make('color_code')
                    ->label('کد رنگ')
                    ->getStateUsing(fn($record) => $record->color_code)
                    ->formatStateUsing(fn($state) => '<span style="background-color: ' . $state . '; padding: 5px 10px; border-radius: 4px; color: white;">' . $state . '</span>')
                    ->html()
                    ->hidden(function($livewire){
                        if($livewire->ownerRecord->have_color == 0){
                            return true;
                        }else{
                            return false;
                        }
                    }),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->after(function ($record) {
                        ProductVarietyDetail::where('variety_detail_id', $this->ownerRecord->id)
                            ->update(['price' => $this->ownerRecord->price]);
                    }),
            ])
            
            ->actions([
                Tables\Actions\EditAction::make()
                    ->after(function ($record, $data) {
                        ProductVarietyDetail::where('variety_detail_id', $record->id)
                            ->update([
                                'price' => $data['price'],
                                'discounted_price' => null,
                                'final_price' => $data['price']
                            ]);
                    }),
            
                Tables\Actions\DeleteAction::make()
                    ->hidden(fn ($record) => $record->has_order()),
            ])

            ->filters([
                //
            ])
           
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
