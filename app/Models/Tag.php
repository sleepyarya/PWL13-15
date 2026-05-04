<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    protected $fillable = ['name', 'slug', 'color'];

    /** Relasi many-to-many ke Product via product_tag pivot. */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }

    /** Relasi many-to-many ke Post via post_tag pivot. */
    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class);
    }
}

