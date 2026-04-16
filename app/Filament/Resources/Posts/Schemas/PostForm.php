<?php

namespace App\Filament\Resources\Posts\Schemas;


use Filament\Schemas\Schema;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            
            // Panggil Wizard dengan path absolut
            Wizard::make([
                
                // STEP 1: INFORMASI UTAMA
                Step::make('Informasi Utama')
                    ->description('Isi judul dan konten postingan')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        Section::make('Konten Utama')
                            ->schema([
                                \Filament\Forms\Components\TextInput::make('title')
                                    ->label('Judul')
                                    ->required()
                                    ->minLength(5)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (Set $set, ?string $state) => 
                                        $set('slug', Str::slug($state))
                                    ),

                                \Filament\Forms\Components\Select::make('category_id')
                                    ->label('Kategori')
                                    ->relationship('category', 'category_name')
                                    ->required()
                                    ->preload(),

                                \Filament\Forms\Components\ColorPicker::make('color')
                                    ->label('Warna')
                                    ->required(),

                                \Filament\Forms\Components\RichEditor::make('content')
                                    ->label('Isi Konten')
                                    ->required()
                                    ->columnSpanFull(),
                            ])->columns(2)
                    ]),

                // STEP 2: PUBLIKASI & MEDIA
                Step::make('Publikasi & Media')
                    ->description('Atur slug, gambar, dan status publish')
                    ->icon('heroicon-o-rocket-launch')
                    ->schema([
                        Section::make('Meta & Media')
                            ->schema([
                                \Filament\Forms\Components\TextInput::make('slug')
                                    ->label('Slug')
                                    ->required()
                                    ->unique(table: 'posts', ignoreRecord: true),

                                \Filament\Forms\Components\FileUpload::make('image')
                                    ->label('Foto Utama')
                                    ->image()
                                    ->disk('public')
                                    ->directory('posts')
                                    ->required(),

                                \Filament\Forms\Components\DateTimePicker::make('published_at')
                                    ->label('Jadwal Tayang')
                                    ->native(false),

                                \Filament\Forms\Components\Toggle::make('is_published')
                                    ->label('Publish Sekarang')
                                    ->onColor('success'),
                            ])->columns(2)
                    ]),

            ])
            ->columnSpanFull() 
            ->skippable(),
        ]);
    }
}