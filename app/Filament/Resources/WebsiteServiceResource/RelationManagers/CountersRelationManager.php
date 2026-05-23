<?php

namespace App\Filament\Resources\WebsiteServiceResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CountersRelationManager extends RelationManager
{
    protected static string $relationship = 'counters';
    protected static ?string $title = 'مدیریت شمارنده ها';
    protected static ?string $modelLabel = "شمارنده";
    protected static ?string $pluralModelLabel  = 'شمارنده';
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('عنوان')
                    ->required()
                    ->maxLength(191),
                Forms\Components\TextInput::make('value')
                    ->label('مقدار')
                    ->required()
                    ->maxLength(191),
                Forms\Components\ColorPicker::make('counter_color')
                    ->label('رنگ زمینه مقدار')
                    ->required() ,
                Forms\Components\RichEditor::make('des')
                    ->label('توضیحات')
                    ->required()
                    ->columnSpanFull() ,
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('عنوان'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
