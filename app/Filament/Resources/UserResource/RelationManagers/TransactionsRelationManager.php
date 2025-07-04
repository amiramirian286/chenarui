<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TransactionsRelationManager extends RelationManager
{
    protected static string $relationship = 'transactions';
    protected static ?string $title = 'مدیریت تراکنش‌ها';
    // protected static ?string $modelLabel = 'آیتم جدید';
    protected static ?string $pluralModelLabel  = 'تراکنش‌ها';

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
                Tables\Columns\TextColumn::make('price')
                    ->numeric()
                    ->suffix(' تومان ')
                    ->label('مبلغ'),
                Tables\Columns\BadgeColumn::make('type')
                    ->label('علت پرداخت')
                    ->sortable()
                    ->searchable()
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        '1' => 'شارژ کیف‌پول',
                        '2' => 'پرداخت از کیف‌پول',
                        '3' => 'پرداخت از درگاه بانکی',
                        '4' => 'عودت وجه',
                        '5' => 'شارژ کیف‌پول توسط مدیریت',
                        '6' => 'کاهش موجودی کیف پول توسط مدیریت',
                        default => 'نامشخص',
                    })
                    ->color(fn(string $state): string => match ($state) {
                        '1' => 'warning',
                        '2' => 'info',
                        '3' => 'primary',
                        '4' => 'gray',
                        '5' => 'success',
                        '6' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('referenceId')
                    ->sortable()
                    ->searchable()
                    ->label('کدپیگیری'),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('وضعیت')
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        '100' => 'موفق',
                        '-200' => 'خطا',
                        default => 'نامشخص',
                    })
                    ->color(fn(string $state): string => match ($state) {
                        '100' => 'success',
                        '-200' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->sortable()
                    ->jalaliDateTime()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('تاریخ ثبت'),
            ])
            ->defaultSort('created_at', 'desc')

            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        '100' => 'موفق',
                        '-200' => 'خطا',
                    ])->label('وضعیت'),

                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        '1' => 'شارژ کیف‌پول',
                        '2' => 'پرداخت از کیف‌پول',
                        '3' => 'پرداخت از درگاه بانکی',
                        '4' => 'عودت وجه',
                        '5' => 'شارژ کیف‌پول توسط مدیریت',
                        '6' => 'کاهش موجودی کیف پول توسط مدیریت',
                    ])->label('علت')
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
                // Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public function canCreate(): bool
    {
        return false;
    }
}
