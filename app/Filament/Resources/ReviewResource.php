<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReviewResource\Pages;
use App\Filament\Resources\ReviewResource\RelationManagers;
use App\Models\Review;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ReviewResource extends Resource
{
    protected static ?string $model = Review::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'مدیریت خدمات';
    protected static ?int $navigationSort = 6;
    protected static ?string $navigationLabel = 'نظرات خدمات';
    protected static ?string $title = 'مدیریت نظرات خدمات';
    protected static ?string $modelLabel = 'نظرات خدمات';
    protected static ?string $pluralModelLabel = 'نظرات خدمات';
    protected static bool $shouldRegisterNavigation = false;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('اطلاعات نظر')->schema([

                    Forms\Components\Placeholder::make('is_show')
                        ->label('وضعیت نمایش')
                        ->content(fn($record) => $record->is_show == 0 ? 'عدم نمایش' : 'در حال نمایش'),

                    // Forms\Components\Placeholder::make('user_id')
                    //     ->label('نام کاربر')
                    //     ->content(fn($record) => $record->user->fname.' '.$record->user->lname ?? 'نامشخص'),

                    Forms\Components\Placeholder::make('product_id')
                        ->label('نام خدمت')
                        ->content(fn($record) => $record->product->fa_name ?? 'نامشخص'),

                    Forms\Components\Placeholder::make('rate')
                        ->label('امتیاز')
                        ->content(fn($record) => $record->rate ?? 'نامشخص'),

                    Forms\Components\Placeholder::make('cm')
                        ->label('نظر کاربر')
                        ->content(fn($record) => $record->cm ?? 'نامشخص'),


                ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.fname')
                    ->label('نام کاربر')
                    ->placeholder('ناشناس')
                ,
                Tables\Columns\TextColumn::make('user.lname')
                    ->label('نام خانوادگی')
                    ->placeholder('ناشناس')
                ,


                Tables\Columns\TextColumn::make('product.fa_name')
                    ->searchable()
                    ->label('نام خدمت'),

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
                Tables\Filters\SelectFilter::make('is_show')
                    ->options([
                        '0' => 'عدم نمایش',
                        '1' => 'در حال نمایش',
                    ])->label('وضعیت')
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make(),

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReviews::route('/'),
            'create' => Pages\CreateReview::route('/create'),
            'edit' => Pages\EditReview::route('/{record}/edit'),
        ];
    }
}
