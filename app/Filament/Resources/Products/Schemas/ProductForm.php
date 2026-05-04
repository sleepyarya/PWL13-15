<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Wizard::make([
                
                // STEP 01: Product Info
                Step::make('Product Info')
                    ->description('Isi Informasi Produk')
                    ->icon('heroicon-o-information-circle')
                    ->schema([
                        Section::make()
                            ->schema([
                                \Filament\Forms\Components\TextInput::make('name')
                                    ->label('Nama Produk')
                                    ->required()
                                    ->minLength(5)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),

                                \Filament\Forms\Components\TextInput::make('slug')
                                    ->label('Slug')
                                    ->disabled()
                                    ->dehydrated()
                                    ->required(),

                                \Filament\Forms\Components\TextInput::make('sku')
                                    ->label('SKU (Kode Unik)')
                                    ->required()
                                    ->unique(ignoreRecord: true),

                                // JS14: Relasi Category – dropdown searchable
                                \Filament\Forms\Components\Select::make('category_id')
                                    ->label('Kategori')
                                    ->relationship('category', 'category_name')
                                    ->searchable()
                                    ->preload()
                                    ->placeholder('Pilih Kategori')
                                    ->columnSpanFull(),

                                // JS15: Relasi Tags – multiple select searchable
                                \Filament\Forms\Components\Select::make('tags')
                                    ->label('Tags')
                                    ->relationship('tags', 'name')
                                    ->multiple()
                                    ->searchable()
                                    ->preload()
                                    ->placeholder('Pilih atau buat tag...')
                                    ->createOptionForm([
                                        \Filament\Forms\Components\TextInput::make('name')
                                            ->label('Nama Tag')
                                            ->required()
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function ($state, callable $set) {
                                                $set('slug', \Illuminate\Support\Str::slug($state));
                                            }),
                                        \Filament\Forms\Components\TextInput::make('slug')
                                            ->label('Slug')
                                            ->required(),
                                        \Filament\Forms\Components\ColorPicker::make('color')
                                            ->label('Warna'),
                                    ])
                                    ->columnSpanFull(),

                                \Filament\Forms\Components\Textarea::make('description')
                                    ->label('Deskripsi Produk')
                                    ->rows(4)
                                    ->columnSpanFull(),
                            ])->columns(3)
                    ]),

                // STEP 02: Product Price and Stock
                Step::make('Product Price and Stock')
                    ->description('Isi Harga Produk')
                    ->icon('heroicon-o-currency-dollar')
                    ->schema([
                        Section::make()
                            ->schema([
                                \Filament\Forms\Components\TextInput::make('price')
                                    ->label('Harga')
                                    ->numeric()
                                    ->prefix('IDR')
                                    ->required()
                                    ->minValue(1),

                                \Filament\Forms\Components\TextInput::make('stock')
                                    ->label('Stok')
                                    ->numeric()
                                    ->required()
                                    ->minValue(0),
                            ])->columns(2)
                    ]),

                // STEP 03: Media and status
                Step::make('Media and status')
                    ->description('Isi Gambar Produk')
                    ->icon('heroicon-o-photo')
                    ->schema([
                        Section::make()
                            ->schema([
                                \Filament\Forms\Components\FileUpload::make('image')
                                    ->label('Gambar Produk')
                                    ->image()
                                    ->disk('public')
                                    ->directory('products')
                                    ->required()
                                    ->preserveFilenames(),

                                \Filament\Forms\Components\Toggle::make('is_active')
                                    ->label('Status Aktif')
                                    ->default(true),

                                \Filament\Forms\Components\Toggle::make('is_featured')
                                    ->label('Featured')
                                    ->default(false),
                            ])
                    ]),
            ])
            ->columnSpanFull()
            // Untuk Filament v4, pastikan tidak ada method skippable() atau hideActions() yang tidak didukung
        ]);
    }
}