<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ReviewsRelationManager extends RelationManager
{
    protected static string $relationship = 'reviews';
    protected static ?string $title = 'مدیریت نظرات';
    protected static ?string $modelLabel = 'نظرات';
    protected static ?string $pluralModelLabel  = 'نظرات';
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('اطلاعات نظر')->schema([

                    Forms\Components\Placeholder::make('user_id')
                        ->label('وضعیت نمایش')
                        ->content(fn($record) => $record->is_show==0 ? 'عدم نمایش' : 'در حال نمایش'),

                    // Forms\Components\Placeholder::make('user_id')
                    //     ->label('نام کاربر')
                    //     ->content(fn($record) => $record->user->name ?? 'نامشخص'),

                    Forms\Components\Placeholder::make('product_id')
                        ->label('نام محصول')
                        ->content(fn($record) => $record->product->fa_name ?? 'نامشخص'), 

                    Forms\Components\Placeholder::make('rate')
                        ->label('امتیاز')
                        ->content(fn($record) => $record->rate ?? 'نامشخص'),

                    Forms\Components\Placeholder::make('comment')
                        ->label('نظر کاربر')
                        ->content(fn($record) => $record->cm ?? 'نامشخص'),


                ])->columns(2),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            // ->recordTitleAttribute('rate')
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->searchable()
                    ->label('کاربر'),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->label('نام نمایشی در نظر'),

                Tables\Columns\TextColumn::make('product.fa_name')
                    ->searchable()
                    ->label('نام محصول'),

                Tables\Columns\TextColumn::make('rate')
                    ->searchable()
                    ->label('امتیاز'),

                Tables\Columns\TextColumn::make('cm')
                    ->searchable()
                    ->words(7)
                    ->label('نظر'),

                Tables\Columns\SelectColumn::make('is_show')
                    ->label('وضعیت نمایش')
                    ->options([
                        '1' => 'در‌حال نمایش',
                        '0' => 'عدم نمایش'
                    ]),

                Tables\Columns\TextColumn::make('created_at')
                    ->sortable()
                    ->jalaliDate()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('تاریخ ثبت'),
                Tables\Columns\TextColumn::make('updated_at')
                    ->sortable()
                    ->jalaliDate()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('تاریخ ویرایش'),
            ])
            ->filters([
                SelectFilter::make('is_show')
                    ->options([
                        '0' => 'عدم نمایش',
                        '1' => 'در حال نمایش',
                    ])->label('وضعیت')
            ])
            ->headerActions([
                // Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make(),

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
