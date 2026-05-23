<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Filament\Resources\OrderResource\RelationManagers\OrderDetailsRelationManager;
use App\Filament\Resources\OrderResource\RelationManagers\TransactionsRelationManager;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\HtmlString;
use Filament\Forms\Components\Placeholder;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'مدیریت خدمات';
    protected static ?int $navigationSort = 5;
    protected static ?string $title = 'سفارشات';
    protected static ?string $modelLabel = 'سفارشات';
    protected static ?string $pluralModelLabel = 'سفارشات';
    protected static bool $shouldRegisterNavigation = false;
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Placeholder::make('id')
                    ->label('شناسه سفارش')
                    ->content(fn(Order $record): ?string => $record->id),
                Forms\Components\Placeholder::make('user')
                    ->label('نام')
                    ->content(fn(Order $record): ?string => $record->user->fname),
                Forms\Components\Placeholder::make('user')
                    ->label('نام خانوادگی')
                    ->content(fn(Order $record): ?string => $record->user->lname),
                Forms\Components\Placeholder::make('user')
                    ->label('شماره تماس')
                    ->content(fn(Order $record): ?string => $record->user->phone),
                Forms\Components\Placeholder::make('send')
                    ->label('نحوه ارسال')
                    ->content(fn(Order $record): ?string => $record->send->title),
                Forms\Components\Placeholder::make('send')
                    ->label('هزینه ارسال')
                    ->content(fn(Order $record): ?string => number_format($record->send->price) . ' تومان'),

                Forms\Components\Placeholder::make('orginal_prices')
                    ->label('مجموع مبلغ سفارش')
                    ->content(
                        function ($record) {
                            if ($record->has_discount()) {
                                return new HtmlString(number_format($record->total_price()) . ' تومان (با احتساب تخفیف) <p style="text-decoration: line-through;" >' . number_format($record->orginal_prices()) . ' تومان </p>');
                            } else {
                                return number_format($record->total_price()) . ' تومان';
                            }
                        }
                    ),

                Forms\Components\Placeholder::make('discount_price')
                    ->label('مجموع مبلغ تخفیف در این سفارش')
                    ->content(fn(Order $record): ?string => number_format($record->orginal_prices() - $record->total_price()) . ' تومان'),

                Forms\Components\Placeholder::make('price')
                    ->label('مبلغ پرداخت شده')
                    ->content(fn(Order $record): ?string => number_format($record->price) . ' تومان'),
                Forms\Components\Placeholder::make('address_name')
                    ->label('نام تحویل گیرنده')
                    ->content(fn(Order $record): ?string => $record->address->fname . ' ' . $record->address->fname),
                Forms\Components\Placeholder::make('address_name')
                    ->label('شماره تحویل گیرنده')
                    ->content(fn(Order $record): ?string => $record->address->phone),
                Forms\Components\Placeholder::make('address_name')
                    ->label('عنوان آدرس محل تحویل')
                    ->content(fn(Order $record): ?string => $record->address->name),
                Forms\Components\Placeholder::make('address')
                    ->label('آدرس محل تحویل')
                    ->content(fn(Order $record): ?string => $record->address->province->title . ' | ' . $record->address->city->title . ' | ' . $record->address->neighbourhood->title . ' - ' . $record->address->address),
                Forms\Components\Placeholder::make('postcode')
                    ->label('کدپستی')
                    ->content(fn(Order $record): ?string => $record->address->postcode),
                Forms\Components\Placeholder::make('unit')
                    ->label('واحد')
                    ->content(fn(Order $record): ?string => $record->address->unit),
                Forms\Components\Select::make('status_id')
                    ->relationship(name: 'status', titleAttribute: 'title')
                    ->label('وضعیت'),
                Forms\Components\Placeholder::make('map')
                    ->columnSpanFull()
                    ->content(fn(Order $record) => new HtmlString(
                        '
                        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
                        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
                        <div id="mapid" style="height: 300px;"></div>
                        <script>
                            document.addEventListener("DOMContentLoaded", function() {
                                var map = L.map("mapid").setView([' . $record->address->lat . ', ' . $record->address->lng . '], 16);
                                L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
                                    maxZoom: 18
                                }).addTo(map);
                                L.marker([' . $record->address->lat . ', ' . $record->address->lng . ']).addTo(map);
                            });
                        </script>'
                    ))
                    ->label('نقشه موقعیت جغرافیایی'),



            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->sortable()
                    ->searchable()
                    ->label('شناسه'),
                Tables\Columns\TextColumn::make('user.fname')
                    ->sortable()
                    ->searchable()
                    ->label('نام'),
                Tables\Columns\TextColumn::make('user.lname')
                    ->searchable()
                    ->sortable()
                    ->label('نام خانوادگی'),
                Tables\Columns\TextColumn::make('user.phone')
                    ->searchable()
                    ->label('شماره تماس'),
                Tables\Columns\TextColumn::make('send.title')
                    ->searchable()
                    ->label('روش ارسال'),
                Tables\Columns\TextColumn::make('status.title')
                    ->sortable()
                    ->searchable()
                    ->label('وضعیت')
                    ->getStateUsing(function ($record) {
                        return $record->status->title ?? 'در انتظار بررسی';
                    }),
                Tables\Columns\TextColumn::make('price')
                    ->numeric()
                    ->sortable()
                    ->label('مبلغ پرداختی'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->relationship(name: 'status', titleAttribute: 'title')
                    ->label('وضعیت'),

                Tables\Filters\Filter::make('show_home')
                    ->label('در انتظار بررسی')
                    ->query(fn(Builder $query): Builder => $query->whereNull('status_id'))
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            OrderDetailsRelationManager::class,
            TransactionsRelationManager::class
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
