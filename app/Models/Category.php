<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\Cacheable;
use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'name_en',
    'slug',
    'description',
    'color',
    'sort_order',
    'is_featured_nav',
    'show_in_sidebar',
    'is_active',
])]
class Category extends Model
{
    use Cacheable, HasFactory, HasSlug;

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_featured_nav' => 'boolean',
            'show_in_sidebar' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function slugSourceField(): string
    {
        return 'name_en';
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function publishedArticles(): HasMany
    {
        return $this->hasMany(Article::class)->published()->latest('published_at');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function scopeNav(Builder $query): Builder
    {
        return $query->active()->where('is_featured_nav', true);
    }

    public function scopeSidebar(Builder $query): Builder
    {
        return $query->active()->where('show_in_sidebar', true);
    }
}
