<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlogResource\Pages;
use App\Filament\Resources\BlogResource\RelationManagers;
use App\Models\Blog;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BlogResource extends Resource
{
    protected static ?string $model = Blog::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

   public static function form(Form $form): Form
{
    return $form
        ->schema([
              TextInput::make('title')
            ->required()
            ->live(onBlur: true)
            ->afterStateUpdated(fn ($state, callable $set) =>
                $set('slug', \Illuminate\Support\Str::slug($state))
            ),
              TextInput::make('slug')
            ->required(),

        Textarea::make('short_description')
            ->rows(3)
            ->required(),

        Textarea::make('full_content')
            ->rows(6)
            ->required(),

        FileUpload::make('main_image')
            ->image()
            ->directory('blogs')
            ->disk('public'),

       FileUpload::make('gallery_images')
    ->multiple()
    ->image()
    ->directory('blogs')
    ->disk('public')
    ->saveUploadedFileUsing(function ($file) {
        return $file->store('blogs', 'public');
    }),

       TextInput::make('tags')
    ->required()
    ->placeholder('e.g. laravel, php, blog'),



   Forms\Components\Textarea::make('description')
                ->required()
                ->rows(5),
        ]);
}
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                  TextColumn::make('id')
            ->sortable(),

        TextColumn::make('title')
            ->searchable()
            ->sortable(),

        TextColumn::make('description')
            ->limit(50) // short text
            ->wrap(),

        TextColumn::make('created_at')
            ->dateTime()
            ->sortable(),    
             TextColumn::make('slug')
            ->copyable(),

        TextColumn::make('short_description')
            ->limit(30),

        ImageColumn::make('main_image')
            ->disk('public')
            ->square()
            ->size(60),

        TextColumn::make('gallery_images')
            ->formatStateUsing(function ($state) {
            return is_array($state)
            ? count($state) . ' images'
            : '0 images';
         }),

        TextColumn::make('tags'),

        TextColumn::make('created_at')
            ->dateTime(),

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
            'index' => Pages\ListBlogs::route('/'),
            'create' => Pages\CreateBlog::route('/create'),
            'edit' => Pages\EditBlog::route('/{record}/edit'),
        ];
    }
}
