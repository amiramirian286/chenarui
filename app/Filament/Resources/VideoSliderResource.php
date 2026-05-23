<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VideoSliderResource\Pages;
use App\Filament\Resources\VideoSliderResource\RelationManagers;
use App\Models\VideoSlider;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VideoSliderResource extends Resource
{
    protected static ?string $model = VideoSlider::class;

    protected static ?string $navigationGroup = 'مدیریت محتوا';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'فیلم‌های اسلایدر';
    protected static ?int $navigationSort = 4;
    protected static ?string $title = 'فیلم‌های اسلایدر';
    protected static ?string $modelLabel = 'فیلم‌های اسلایدر';
    protected static ?string $pluralModelLabel = 'فیلم‌های اسلایدر';
    protected static bool $shouldRegisterNavigation = false;
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('file_name')
                    ->directory('slider')
                    ->acceptedFileTypes(['video/mp4', 'video/mov', 'video/avi'])
                    ->maxSize(10240)
                    ->label('ویدیو'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('شناسه فیلم'),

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
            'index' => Pages\ListVideoSliders::route('/'),
            'create' => Pages\CreateVideoSlider::route('/create'),
            'edit' => Pages\EditVideoSlider::route('/{record}/edit'),
        ];
    }
}
