<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\DateTimePicker;
use Illuminate\Support\Str;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([

                // ── KIRI: Post Details (span 2/3) ─────────────────────────
                Section::make('Post Details')
                    ->description('Fill in the details of the post')
                    ->icon('heroicon-o-document-text')
                    ->schema([

                        TextInput::make('title')
                            ->label('Title')
                            ->required()
                            ->minLength(5)
                            ->live(onBlur: true)
                            ->afterStateUpdated(
                                fn (Set $set, ?string $state) => $set('slug', Str::slug($state))
                            ),

                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->unique(table: 'posts', ignoreRecord: true),

                        Select::make('category_id')
                            ->label('Category')
                            ->relationship('category', 'category_name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        ColorPicker::make('color')
                            ->label('Color'),

                        RichEditor::make('content')
                            ->label('Content')
                            ->required()
                            ->columnSpanFull(),

                    ])
                    ->columns(2)
                    ->columnSpan(2),

                // ── KANAN: Image + Meta (span 1/3) ────────────────────────
                Grid::make(1)
                    ->schema([

                        Section::make('Image Upload')
                            ->schema([
                                FileUpload::make('image')
                                    ->label('Image')
                                    ->image()
                                    ->disk('public')
                                    ->directory('posts')
                                    ->required(),
                            ]),

                        Section::make('Meta Information')
                            ->schema([
                                Toggle::make('is_published')
                                    ->label('Published')
                                    ->onColor('success')
                                    ->default(false),

                                DateTimePicker::make('published_at')
                                    ->label('Published at')
                                    ->native(false),

                                // Tags multiple select
                                Select::make('tags')
                                    ->label('Tags')
                                    ->relationship('tags', 'name')
                                    ->multiple()
                                    ->searchable()
                                    ->preload()
                                    ->placeholder('Pilih tag...')
                                    ->createOptionForm([
                                        TextInput::make('name')
                                            ->label('Nama Tag')
                                            ->required()
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function ($state, callable $set) {
                                                $set('slug', \Illuminate\Support\Str::slug($state));
                                            }),
                                        TextInput::make('slug')
                                            ->label('Slug')
                                            ->required(),
                                        \Filament\Forms\Components\ColorPicker::make('color')
                                            ->label('Warna'),
                                    ]),
                            ]),

                    ])
                    ->columnSpan(1),

            ]);
    }
}