<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['slug', 'name', 'label', 'description', 'summary', 'sort', 'home_sort'];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class)->orderBy('sort')->orderBy('id');
    }

    public function activeProducts(): HasMany
    {
        return $this->products()->where('is_active', true);
    }
}
