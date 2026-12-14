<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['question', 'is_active', 'ends_at'])]
class Poll extends Model
{
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'ends_at' => 'datetime',
        ];
    }

    public function options(): HasMany
    {
        return $this->hasMany(PollOption::class);
    }

    public function scopeCurrent(Builder $query): Builder
    {
        return $query->where('is_active', true)->latest();
    }

    public function totalVotes(): int
    {
        return (int) $this->options->sum('votes_count');
    }
}
