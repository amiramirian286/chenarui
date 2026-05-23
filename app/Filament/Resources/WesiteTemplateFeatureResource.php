<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WesiteTemplateFeatureResource\Pages;
use App\Filament\Resources\WesiteTemplateFeatureResource\RelationManagers;
use App\Models\WesiteTemplateFeature;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WesiteTemplateFeatureResource extends Resource
{
    protected static ?string $model = WesiteTemplateFeature::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'مدیریت قالب ها';
    protected static ?string $navigationLabel = 'مدیریت ویژگی قالب';
    protected static ?int $navigationSort = 2;
    protected static ?string $title = 'مدیریت ویژگی قالب';
    protected static ?string $modelLabel = 'مدیریت ویژگی قالب';
    protected static ?string $pluralModelLabel = 'مدیریت ویژگی قالب';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->label('عنوان')
                    ->maxLength(191),
                Forms\Components\FileUpload::make('image_path')
                    ->label('تصویر')
                    ->image()
                    ->required(),
                Forms\Components\RichEditor::make('des')
                    ->label('توضیحات')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\Select::make('type')
                    ->options(
                        ['wordpress' => 'ورد پرس', 'html' => 'html']
                    )
                    ->required()
                    ->label('نوع قالب'),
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
                    ->label('تاریخ بروزرسانی')
                    ->sortable()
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWesiteTemplateFeatures::route('/'),
            'create' => Pages\CreateWesiteTemplateFeature::route('/create'),
            'edit' => Pages\EditWesiteTemplateFeature::route('/{record}/edit'),
        ];
    }
}
