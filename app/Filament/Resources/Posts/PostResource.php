<?php

namespace App\Filament\Resources\Posts;

use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Posts\Pages\EditPost;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Filament\Resources\Posts\Schemas\PostForm;
use App\Filament\Resources\Posts\Tables\PostsTable;
use App\Filament\Resources\Posts\RelationManagers\TagsRelationManager;
use App\Models\Post;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema; // Tetap pakai Schema sesuai keinginan sistemmu
use Filament\Tables\Table;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    // Gunakan string langsung untuk icon agar tidak konflik dengan tipe data BackedEnum
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-rectangle-stack';

    // Biasanya post menggunakan 'title', tapi jika di database kamu 'name', biarkan 'name'
    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        // Memanggil konfigurasi dari PostForm menggunakan Schema
        return PostForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PostsTable::configure($table);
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
            'index' => ListPosts::route('/'),
            'create' => CreatePost::route('/create'),
            'edit' => EditPost::route('/{record}/edit'),
        ];
    }
}