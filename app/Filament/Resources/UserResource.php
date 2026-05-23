<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Filament\Resources\UserResource\RelationManagers\ReviewsRelationManager;
use App\Filament\Resources\UserResource\RelationManagers\TransactionsRelationManager;
use App\Filament\Resources\UserResource\RelationManagers\WithdrawalRelationManager;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Filters\SelectFilter;


class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationGroup = 'مدیریت اعضا';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'کاربران';
    protected static ?int $navigationSort = 4;
    protected static ?string $title = 'کاربران';
    protected static ?string $modelLabel = 'کاربر';
    protected static ?string $pluralModelLabel = 'کاربران';
    protected static bool $shouldRegisterNavigation = false;
    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                // Forms\Components\FileUpload::make('profile_photo_path')
                //     ->label('تصویر پروفایل')
                //     ->directory('user')
                //     ->image()
                //     ->columnSpanFull()
                //     ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                //     ->maxSize(4096),

                Forms\Components\TextInput::make('fname')
                    ->label('نام')
                    ->default('کاربر شرکت برنامه نویسی چنارخیام')
                    ->required(),

                Forms\Components\TextInput::make('lname')->label('نام خانوادگی')->nullable(),

                Forms\Components\TextInput::make('phone')
                    ->label('تلفن')
                    ->disabledOn('edit')
                    ->unique(ignoreRecord: true)
                    ->required(),

                Forms\Components\TextInput::make('email')
                    ->label('ایمیل')
                    ->email(),


                Forms\Components\TextInput::make('wallet')
                    ->label('موجودی کیف‌پول')
                    ->suffix('تومان')
                    ->default(0)
                    ->numeric(),

                Forms\Components\TextInput::make('iban')
                    ->label('شماره شبا')
                    ->unique(ignoreRecord: true)
                    ->numeric()
                    ->suffix('-IR')
                    ->nullable(),

                Forms\Components\Toggle::make('has_access')
                    ->label('دسترسی فعال')
                    ->default(1),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('شناسه')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('fname')->label('نام')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('lname')->label('نام خانوادگی')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('phone')->label('تلفن')->searchable(),
                Tables\Columns\TextColumn::make('wallet')->label('موجودی کیف پول')->sortable()->numeric()->suffix('تومان'),
                Tables\Columns\ToggleColumn::make('has_access')->label('دسترسی فعال'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('has_access')
                    ->options([
                        '1' => 'دسترسی فعال',
                        '0' => 'دسترسی مسدود',
                    ])
                    ->label('وضعیت دسترسی')
                    ->attribute('has_access')
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
            ]);
    }

    public static function getRelations(): array
    {
        return [
            TransactionsRelationManager::class,
            ReviewsRelationManager::class,
            WithdrawalRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }


}
