<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\Cacheable;
use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'title',
    'slug',
    'category_label',
    'cover_image',
    'slides',
    'is_active',
    'views_count',
])]
class WebStory extends Model
{
    use Cacheable, HasSlug;

    protected function casts(): array
    {
        return [
            'slides' => 'array',
            'is_active' => 'boolean',
            'views_count' => 'integer',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->latest();
    }
}
