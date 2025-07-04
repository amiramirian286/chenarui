<?php

namespace App\Filament\Resources\ProductResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Mohamedsabil83\FilamentFormsTinyeditor\Components\TinyEditor;


class ProductFeaturesRelationManager extends RelationManager
{
    protected static string $relationship = 'product_features';
    protected static ?string $title = 'مدیریت توضیحات و ویژگی‌ها';
    protected static ?string $modelLabel = 'توضیح جدید';
    protected static ?string $pluralModelLabel  = 'توضیحات و ویژگی‌ها';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                // Forms\Components\TextInput::make('product_id')
                //     ->required()
                //     ->maxLength(255),

                Forms\Components\Select::make('type')
                    ->options([
                        '0' => 'مشخصات اختصاصی',
                        '1' => 'مشخصه‌ها',
                        '2' => 'روش مصرف',
                        '3' => 'شرایط نگهداری',
                        '4' => 'ترکیبات',
                        '5' => 'هشدار مصرف',
                        '6' => 'موارد استفاده',
                    ])
                    ->columnSpanFull()
                    ->label('نوع توضیحات')
                    ->required(),

                // Forms\Components\RichEditor::make('des')
                //     ->label('توضیحات')
                //     ->columnSpanFull()
                //     ->required(),
                
                TinyEditor::make('des')
                    ->columnSpanFull()
                    ->required()
                    ->label('توضیحات')
                    

            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            // ->recordTitleAttribute('type')
            ->columns([
                Tables\Columns\TextColumn::make('type')
                    ->label('نوع توضیحات')
                    ->formatStateUsing(fn($state) => match ($state) {
                        '0' => 'مشخصات اختصاصی',
                        '1' => 'مشخصه‌ها',
                        '2' => 'روش مصرف',
                        '3' => 'شرایط نگهداری',
                        '4' => 'ترکیبات',
                        '5' => 'هشدار مصرف',
                        '6' => 'موارد استفاده',
                        default => 'نامشخص',
                    }),

                // Tables\Columns\TextColumn::make('des')
                //     ->words(10)
                //     ->html()
                //     ->label('توضیحات'),



            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
