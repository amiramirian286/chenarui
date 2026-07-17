<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlogResource\Pages;
use App\Filament\Resources\BlogResource\RelationManagers;
use App\Filament\Resources\BlogResource\RelationManagers\TagsRelationManager;
use App\Models\Blog;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Malzariey\FilamentLexicalEditor\FilamentLexicalEditor;
class BlogResource extends Resource
{
    protected static ?string $model = Blog::class;

    protected static ?string $navigationGroup = 'مدیریت محتوا';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'مقالات';
    protected static ?int $navigationSort = 4;
    protected static ?string $title = 'مقالات';
    protected static ?string $modelLabel = 'مقالات';
    protected static ?string $pluralModelLabel = 'مقالات';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(100)
                    ->label('موضوع'),
                    
                Forms\Components\TextInput::make('slug')
                    ->label('اسلاگ')
                    ->nullable()
                    ->maxLength(255)
                    ->regex('/^[\p{Arabic}A-Za-z0-9\-]+$/u')
                    ->helperText('می‌توانید اسلاگ فارسی یا انگلیسی وارد کنید. فقط حروف، اعداد و خط تیره مجاز است.')
                    ->columnSpan(1),


                Forms\Components\Select::make('category_id')
                    ->options(
                        function () {
                            return Category::all()->pluck('title', 'id');
                        }
                    )
                    ->required()
                    ->searchable()
                    ->preload()
                    ->label('دسته بندی'),

                Forms\Components\FileUpload::make('image_path')
                    ->directory('blog')
                    ->image()
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(2048)
                    ->required()
                    ->label('تصویر'),

                Forms\Components\FileUpload::make('audio_path')
                    ->directory('blog')
                    ->acceptedFileTypes(['audio/ogg', 'audio/mpeg'])
                    ->maxSize(10240)
                    ->label('توضیحات صوتی'),

                Forms\Components\FileUpload::make('video_path')
                    ->directory('blog')
                    ->acceptedFileTypes(['video/mp4', 'video/mov', 'video/avi'])
                    ->maxSize(10240)
                    ->label('ویدیو'),

                Forms\Components\FileUpload::make('document_path')
                    ->directory('workout')
                    ->acceptedFileTypes(['application/pdf'])
                    ->maxSize(1024)
                    ->nullable()
                    ->downloadable()
                    ->openable()
                    ->label('فایل PDF'),

                FilamentLexicalEditor::make('short_des')
                    ->required()
                    ->columnSpanFull()
                    ->label('توضیحات کوتاه'),

                FilamentLexicalEditor::make('des')
                    ->columnSpanFull()
                    ->required()
                    ->label('توضیحات'),


                Forms\Components\ToggleButtons::make('impo')
                    ->label('نمایش در مقالات مهم')
                    ->options([
                        0 => 'نمایش داده نشود',
                        1 => 'نمایش داده شود',
                    ])
                    ->inline()
                    ->required(),

                    
                Forms\Components\TextInput::make('meta_title')
                    ->label('Meta Title')
                    ->maxLength(255)
                    ->columnSpan(1),

                Forms\Components\Textarea::make('meta_description')
                    ->label('Meta Description')
                    ->rows(3)
                    ->columnSpan(1),

                Forms\Components\TagsInput::make('meta_keywords')
                    ->label('Meta Keywords')
                    ->placeholder('کلمات کلیدی را وارد کنید - بعد از هر کلمه اینتر را بزنید')
                    ->columnSpan(1),

                Forms\Components\Repeater::make('meta_faq')
                    ->label('سوالات پرتکرار (FAQ Schema)')
                    ->schema([
                Forms\Components\TextInput::make('question')
                    ->label('سؤال')
                    ->required(),
                Forms\Components\Textarea::make('answer')
                    ->label('پاسخ')
                    ->required(),
                    ])
                    ->collapsible()
                    ->default([])
                    ->columnSpanFull(),


                Forms\Components\Textarea::make('meta')
                    ->columnSpanFull()
                    ->label('متا تگ ها'),

                    


                // Forms\Components\ToggleButtons::make('lang')
                //     ->options([
                //         'fa' => 'فارسی',
                //         'en' => 'انگلیسی'
                //     ])
                //     ->inline()
                //     ->live()
                //     ->default('fa')
                //     ->label('زبان'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('تصویر'),
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->label('موضوع'),
                Tables\Columns\TextColumn::make('category.title')
                    ->numeric()
                    ->sortable()
                    ->label('دسته بندی'),
                Tables\Columns\TextColumn::make('short_des')
                    ->numeric()
                    ->sortable()
                    ->html()
                    ->words(7)
                    ->label('توضیحات کوتاه'),
                // Tables\Columns\SelectColumn::make('lang')
                //     ->options([
                //         'fa' => 'فارسی',
                //         'en' => 'انگلیسی'
                //     ])
                //     ->selectablePlaceholder(false)
                //     ->searchable()
                //     ->label('زبان'),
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
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            TagsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBlogs::route('/'),
            'create' => Pages\CreateBlog::route('/create'),
            'edit' => Pages\EditBlog::route('/{record}/edit'),
        ];
    }
}
