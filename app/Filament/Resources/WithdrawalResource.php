<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WithdrawalResource\Pages;
use App\Filament\Resources\WithdrawalResource\RelationManagers;
use App\Models\Withdrawal;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WithdrawalResource extends Resource
{
    protected static ?string $model = Withdrawal::class;

    protected static ?string $navigationGroup = 'مدیریت اعضا';
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationLabel = 'برداشت از حساب';
    protected static ?string $title = 'برداشت از حساب';
    protected static ?string $modelLabel = 'درخواست برداشت';
    protected static ?string $pluralModelLabel  = 'درخواست‌های برداشت از حساب';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('اطلاعات برداشت')
                    ->schema([

                        Forms\Components\Placeholder::make('id')
                            ->label('شناسه درخواست')
                            ->content(fn($record) => $record->id ?? 'نامشخص'),

                        Forms\Components\TextInput::make('price')
                            ->label('مبلغ برداشت')
                            ->numeric()
                            ->disabled()
                            ->required()
                            ->suffix('تومان'),

                        Forms\Components\Placeholder::make('user')
                            ->label('کاربر')
                            ->content(fn($record) => $record->user->fname . ' ' . $record->user->lname ?? 'نامشخص'),
                        // ->content(fn($record) => dd($record->user)),

                        Forms\Components\Placeholder::make('iban')
                            ->label('شماره شبا ')
                            ->content(fn($record) => 'IR-' . $record->user->iban ?? 'نامشخص'),


                        Forms\Components\TextInput::make('wallet')
                            ->label('موجودی کیف پول در زمان ثبت درخواست')
                            ->numeric()
                            ->suffix('تومان')
                            ->disabled(),
                            
                        Forms\Components\Placeholder::make('wallet_old')
                            ->label('موجودی فعلی کیف پول')
                            ->content(fn($record) => number_format($record->user->wallet).' تومان' ?? 'نامشخص'),


                    ])->columns(2), // نمایش در دو ستون

                Forms\Components\Section::make('وضعیت و پاسخ')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('وضعیت درخواست')
                            ->options([
                                0 => 'در انتظار بررسی',
                                1 => 'تایید شده',
                                2 => 'رد شده',
                                3 => 'تکمیل شده',
                            ])
                            ->default(0)
                            ->disabled(
                                function ($record) {
                                    if ($record->status == 2 || $record->status == 3) {
                                        return true;
                                    } else {
                                        return false;
                                    }
                                }
                            )
                            ->required(),

                        Forms\Components\Textarea::make('response')
                            ->label('پاسخ مدیر')
                            ->disabled(
                                function ($record) {
                                    if ($record->status == 2 || $record->status == 3) {
                                        return true;
                                    } else {
                                        return false;
                                    }
                                }
                            )
                            ->nullable(),

                        Forms\Components\FileUpload::make('file_path')
                            ->directory('withdrawal')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'application/pdf'])
                            ->maxSize(2048)
                            ->nullable()
                            ->disabled(
                                function ($record) {
                                    if ($record->status == 2 || $record->status == 3) {
                                        return true;
                                    } else {
                                        return false;
                                    }
                                }
                            )
                            ->downloadable()
                            ->label('رسید واریزی'),
                    ]),

                Forms\Components\Section::make('زمان‌ثبت')
                    ->schema([
                  

                        Forms\Components\Placeholder::make('created_at')
                            ->label('زمان ثبت درخواست')
                            ->content(fn($record) => \Morilog\Jalali\CalendarUtils::strftime('j F Y / H:i', strtotime($record->created_at)) ?? 'نامشخص'),

                        Forms\Components\Placeholder::make('created_at')
                            ->label('آخرین تغییر وضعیت')
                            ->content(fn($record) => \Morilog\Jalali\CalendarUtils::strftime('j F Y / H:i', strtotime($record->updated_at)) ?? 'نامشخص'),

                  
                    ])->hiddenOn('create'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('شناسه درخواست')
                    ->numeric()
                    ->searchable()
                    ->sortable(),


                Tables\Columns\TextColumn::make('price')
                    ->label('مبلغ درخواست برداشت (تومان)')
                    ->numeric()
                    ->searchable()
                    ->suffix('تومان')
                    ->sortable(),
                // ->money('IRR'), // تنظیم واحد پولی

                Tables\Columns\TextColumn::make('user')
                    ->label('کاربر')
                    ->formatStateUsing(fn($state) => $state->fname . '  ' . $state->lname)
                    ->searchable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('wallet')
                    ->label('موجودی کیف پول در زمان ثبت درخواست')
                    ->searchable()
                    ->suffix('تومان')
                    ->sortable()
                    ->numeric(),

                Tables\Columns\TextColumn::make('user.wallet')
                    ->label('موجودی فعلی کیف پول')
                    ->searchable()
                    ->sortable()
                    ->suffix('تومان')
                    ->numeric(),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('وضعیت')
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        '0' => 'در انتظار بررسی',
                        '1' => 'تایید شده',
                        '2' => 'رد شده',
                        '3' => 'تکمیل شده',
                        default => 'نامشخص',
                    })
                    ->color(fn(string $state): string => match ($state) {
                        '0' => 'warning', // زرد
                        '1' => 'success', // سبز
                        '2' => 'danger',  // قرمز
                        '3' => 'primary',  // قرمز
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ درخواست')
                    ->sortable()
                    ->searchable()
                    ->jalaliDateTime(),

            ])
            ->filters([

                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        '0' => 'در انتظار بررسی',
                        '1' => 'تایید شده',
                        '2' => 'رد شده',
                        '3' => 'تکمیل شده',
                    ])->label('وضعیت')
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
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

    public static function canCreate(): bool
    {
        return false;
    }


    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWithdrawals::route('/'),
            'create' => Pages\CreateWithdrawal::route('/create'),
            'edit' => Pages\EditWithdrawal::route('/{record}/edit'),
        ];
    }
}
