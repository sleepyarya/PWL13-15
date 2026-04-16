<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\IconEntry;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Tabs::make('Detail Produk')
                    ->tabs([
                        // TAB 1: Product Details
                        Tab::make('Product Details')
                            ->icon('heroicon-o-information-circle') // Poin 4: Icon Berbeda
                            ->schema([
                                TextEntry::make('name')
                                    ->label('Product Name')
                                    ->weight('bold')
                                    ->color('warning'),
                                TextEntry::make('sku')
                                    ->label('SKU')
                                    ->badge()
                                    ->color('info'),
                                TextEntry::make('description')
                                    ->label('Description')
                                    ->markdown()
                                    ->columnSpanFull(),
                            ])->columns(2),

                        // TAB 2: Product Price and Stock
                        Tab::make('Product Price and Stock')
                            ->icon('heroicon-o-currency-dollar') // Poin 4: Icon Berbeda
                            // POIN 1 & 2: Badge Dinamis & Warna Berbeda
                            ->badge(fn ($record) => $record->stock) 
                            ->badgeColor(fn ($record) => $record->stock > 10 ? 'success' : 'danger')
                            ->schema([
                                TextEntry::make('price')
                                    ->label('Product Price')
                                    ->money('IDR')
                                    ->color('success'),
                                TextEntry::make('stock')
                                    ->label('Product Stock')
                                    ->weight('bold'),
                            ])->columns(2),

                        // TAB 3: Image and Status
                        Tab::make('Image and Status')
                            ->icon('heroicon-o-photo') // Poin 4: Icon Berbeda
                            ->schema([
                                ImageEntry::make('image')
                                    ->label('Product Image')
                                    ->disk('public')
                                    ->size(200),
                                
                                \Filament\Schemas\Components\Section::make('Status')
                                    ->schema([
                                        IconEntry::make('is_active')
                                            ->label('Is Active?')
                                            ->boolean(),
                                        IconEntry::make('is_featured')
                                            ->label('Is Featured?')
                                            ->boolean(),
                                    ])->columns(2)
                            ]),
                    ])
                    ->columnSpanFull()
            ]);
    }
}