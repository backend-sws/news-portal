<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title',
    'slot',
    'image_url',
    'target_url',
    'is_active',
    'starts_at',
    'ends_at',
])]
class Advertisement extends Model
{
    use Cacheable;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function scopeActiveSlot(Builder $query, string $slot): Builder
    {
        return $query->where('slot', $slot)
            ->where('is_active', true)
            ->where(function (Builder $subQuery): void {
                $subQuery->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function (Builder $subQuery): void {
                $subQuery->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            });
    }
}
