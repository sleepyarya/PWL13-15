<?php

namespace App\Filament\Resources\Categories\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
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
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\ColorPicker;
use Illuminate\Support\Str;
use Filament\Schemas\Components\Utilities\Set;

class PostsRelationManager extends RelationManager
{
    // Relasi belongsToMany di Category model
    protected static string $relationship = 'posts';
    protected static ?string $title = 'Posts';

    /**
     * Form untuk create/edit post dari dalam halaman Category.
     */
    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('Title')
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),

            TextInput::make('slug')
                ->label('Slug')
                ->required()
                ->unique(table: 'posts', ignoreRecord: true),

            ColorPicker::make('color')
                ->label('Color'),

            RichEditor::make('content')
                ->label('Content')
                ->required()
                ->columnSpanFull(),

            FileUpload::make('image')
                ->label('Image')
                ->image()
                ->disk('public')
                ->directory('posts')
                ->columnSpanFull(),

            DateTimePicker::make('published_at')
                ->label('Published at')
                ->native(false),

            Toggle::make('is_published')
                ->label('Published')
                ->onColor('success')
                ->default(false),
        ])->columns(2);
    }

    /**
     * Tabel posts dalam kategori ini — tampil di halaman Edit Category.
     */
    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Created at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->headerActions([
                // Tombol "New post" — buat post baru dan langsung asosiasikan
                CreateAction::make()->label('New post'),
                // Tombol "Associate" — pilih post yang sudah ada
                AssociateAction::make()
                    ->recordSelectSearchColumns(['title', 'slug'])
                    ->recordSelectOptionsQuery(fn ($query) => $query->orderBy('title')),
            ])
            ->actions([
                EditAction::make(),
                // Dissociate = lepas relasi many-to-many (tidak hapus post)
                DissociateAction::make(),
                DeleteAction::make()->requiresConfirmation(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DissociateBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('posts.created_at', 'desc');
    }
}
