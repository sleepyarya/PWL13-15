<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    // Daftarkan kolom mana aja yang boleh diisi user
    protected $fillable = ['category_name', 'color'];

    // Relasi many-to-many via tabel pivot post_category
    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class, 'post_category');
    }

    // JS15: Relasi ke produk-produk dalam kategori ini
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}