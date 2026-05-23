<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WesiteTemplateResource\Pages;
use App\Filament\Resources\WesiteTemplateResource\RelationManagers;
use App\Models\TemplateCategory;
use App\Models\WesiteTemplate;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WesiteTemplateResource extends Resource
{
    protected static ?string $model = WesiteTemplate::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'مدیریت قالب ها';
    protected static ?string $navigationLabel = 'مدیریت قالب';
    protected static ?int $navigationSort = 2;
    protected static ?string $title = 'مدیریت قالب';
    protected static ?string $modelLabel = 'مدیریت قالب';
    protected static ?string $pluralModelLabel = 'مدیریت قالب';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->label('عنوان')
                    ->maxLength(191),
                Forms\Components\TextInput::make('demo_link')
                    ->required()
                    ->label('لینک دمو')
                    ->maxLength(191),
                Forms\Components\TextInput::make('dl_link')
                    ->required()
                    ->label('لینک دانلود')
                    ->maxLength(191),
                Forms\Components\FileUpload::make('image_path')
                    ->image()
                    ->label('تصویر قالب')
                    ->required(),
                Forms\Components\Select::make('template_category_id')
                    ->options(
                        function () {
                            return TemplateCategory::all()->pluck('title', 'id');
                        }
                    )
                    ->required()
                    ->searchable()
                    ->preload()
                    ->label('دسته بندی'),
                Forms\Components\Select::make('type')
                    ->options(
                        [
                            'wordpress' => 'ورد پرس',
                            'html' => 'html'
                        ]
                    )
                    ->required()
                    ->label('نوع قالب'),
                Forms\Components\TextInput::make('like')
                    ->required()
                    ->label('تعداد لایک')
                    ->numeric(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('عنوان')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('image_path')->label('تصویر'),
                Tables\Columns\TextColumn::make('template_category.title')
                    ->numeric()
                    ->sortable()
                    ->label('دسته بندی'),
                Tables\Columns\TextColumn::make('like')
                    ->numeric()
                    ->label('تعداد لایک')
                    ->sortable(),
                Tables\Columns\TextColumn::make('type')
                    ->formatStateUsing(function ($state) {
                        return [
                            'wordpress' => 'وردپرس',
                            'html' => 'html',
                        ][$state] ?? 'نامشخص';
                    })
                    ->label('نوع')
                ,
                Tables\Columns\TextColumn::make('created_at')
                    ->jalaliDateTime()
                    ->sortable()
                    ->label('تاریخ ایجاد')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->jalaliDateTime()
                    ->sortable()
                    ->label('تاریخ بروزرسانی')
                    ->toggleable(isToggledHiddenByDefault: true),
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
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWesiteTemplates::route('/'),
            'create' => Pages\CreateWesiteTemplate::route('/create'),
            'edit' => Pages\EditWesiteTemplate::route('/{record}/edit'),
        ];
    }
}
