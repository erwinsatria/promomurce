<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['name', 'slug', 'description', 'image', 'icon', 'parent_id', 'sort_order', 'is_active'])]
class Category extends Model
{
    protected static function booted(): void
    {
        static::creating(function (Category $category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('sort_order');
    }

    public function allChildren(): HasMany
    {
        return $this->children()->with('allChildren');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function scopeRoots($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getAncestors(): array
    {
        $ancestors = [];
        $category = $this->parent;

        while ($category) {
            array_unshift($ancestors, $category);
            $category = $category->parent;
        }

        return $ancestors;
    }

    public function getBreadcrumb(): string
    {
        $ancestors = $this->getAncestors();
        $names = array_map(fn ($cat) => $cat->name, $ancestors);
        $names[] = $this->name;

        return implode(' > ', $names);
    }
}
