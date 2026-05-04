<?php

namespace App\Filament\Resources\Products\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ColorColumn;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\AssociateAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ColorPicker;
use Illuminate\Support\Str;
use Filament\Schemas\Components\Utilities\Set;

class TagsRelationManager extends RelationManager
{
    protected static string $relationship = 'tags';
    protected static ?string $title = 'Tags';

    /**
     * Form untuk create/edit tag dari dalam halaman Product.
     */
    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nama Tag')
                ->required()
                ->maxLength(50)
                ->live(onBlur: true)
                ->afterStateUpdated(
                    fn (Set $set, ?string $state) => $set('slug', Str::slug($state))
                ),

            TextInput::make('slug')
                ->label('Slug')
                ->required()
                ->unique(table: 'tags', ignoreRecord: true),

            ColorPicker::make('color')
                ->label('Warna Badge'),
        ])->columns(3);
    }

    /**
     * Tabel tags yang tampil di halaman Edit/View Product.
     */
    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')
                    ->label('Tag')
                    ->badge()
                    ->color(fn ($record) => $record->color ?? 'primary')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('color')
                    ->label('Warna')
                    ->formatStateUsing(fn ($state) => '<span style="display:inline-block;width:20px;height:20px;background:' . $state . ';border-radius:4px;border:1px solid #555;"></span>')
                    ->html(),

                TextColumn::make('products_count')
                    ->label('Produk')
                    ->counts('products')
                    ->badge()
                    ->color('info'),
            ])
            ->headerActions([
                CreateAction::make()->label('Buat Tag Baru'),
                AssociateAction::make()
                    ->recordSelectSearchColumns(['name', 'slug'])
                    ->recordSelectOptionsQuery(fn ($query) => $query->orderBy('name')),
            ])
            ->actions([
                EditAction::make(),
                DissociateAction::make(),
                DeleteAction::make()->requiresConfirmation(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DissociateBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
