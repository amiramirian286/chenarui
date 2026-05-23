<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WebOrderResource\Pages;
use App\Models\WebOrder;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class WebOrderResource extends Resource
{
    protected static ?string $model = WebOrder::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'مدیریت فروشگاه';
    protected static ?string $navigationLabel = 'مدیریت سفارشات';
    protected static ?int $navigationSort = 2;
    protected static ?string $title = 'مدیریت سفارشات';
    protected static ?string $modelLabel = 'مدیریت سفارشات';
    protected static ?string $pluralModelLabel = 'مدیریت سفارشات';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                // اطلاعات کاربر (فقط نمایش)
                Forms\Components\Placeholder::make('fname')
                    ->label('نام')
                    ->content(fn($record) => $record?->user?->fname),

                Forms\Components\Placeholder::make('lname')
                    ->label('نام خانوادگی')
                    ->content(fn($record) => $record?->user?->lname),

                Forms\Components\Placeholder::make('phone')
                    ->label('موبایل')
                    ->content(fn($record) => $record?->user?->phone),

                Forms\Components\Placeholder::make('email')
                    ->label('ایمیل')
                    ->content(fn($record) => $record?->user?->email),
                Forms\Components\Placeholder::make('product')
                    ->label('محصول')
                    ->content(fn($record) => $record?->web_product?->title),

                // لینک قابل تغییر
                Forms\Components\TextInput::make('web_link')
                    ->label('لینک')
                    ->maxLength(191),

                // وضعیت قابل تغییر
                Forms\Components\Select::make('status')
                    ->label('وضعیت')
                    ->options([
                        'pending' => 'درانتظار',
                        'processing' => 'درحال انجام',
                        'completed' => 'تکمیل شده',
                    ])
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $query->where(function ($q) {
                    $q->where('payment_status', 'paid');
                })->orderBy('id', 'DESC');
            })
            ->columns([

                Tables\Columns\TextColumn::make('user.fname')
                    ->label('نام')
                    ->searchable(),

                Tables\Columns\TextColumn::make('user.lname')
                    ->label('نام خانوادگی')
                    ->searchable(),

                Tables\Columns\TextColumn::make('user.phone')
                    ->label('موبایل')
                    ->searchable(),

                Tables\Columns\TextColumn::make('user.email')
                    ->label('ایمیل')
                    ->searchable(),

                Tables\Columns\TextColumn::make('webProduct.title')
                    ->label('محصول')
                    ->searchable(),

                Tables\Columns\TextColumn::make('price')
                    ->label('مبلغ')
                    ->suffix('تومان')
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->label('وضعیت')
                    ->formatStateUsing(function ($state) {
                        return match ($state) {
                            'pending' => 'در انتظار',
                            'processing' => 'در حال انجام',
                            'completed' => 'تکمیل شده',
                            default => $state,
                        };
                    })
                    ->color(function ($state) {
                        return match ($state) {
                            'pending' => 'warning',
                            'processing' => 'primary',
                            'completed' => 'success',
                            default => 'secondary',
                        };
                    })
                    ->sortable(),  

                Tables\Columns\TextColumn::make('created_at')
                    ->jalaliDateTime()
                    ->label('تاریخ سفارش')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWebOrders::route('/'),
            'create' => Pages\CreateWebOrder::route('/create'),
            'edit' => Pages\EditWebOrder::route('/{record}/edit'),
        ];
    }
}