<?php

declare(strict_types=1);

namespace App\Traits;

use App\Services\HindiSearchService;
use Illuminate\Database\Eloquent\Builder;

trait Filterable
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $terms = HindiSearchService::expandTerms($search);

                $query->where(function (Builder $subQuery) use ($terms): void {
                    foreach ($terms as $term) {
                        $subQuery->orWhere('title', 'like', "%{$term}%")
                            ->orWhere('excerpt', 'like', "%{$term}%")
                            ->orWhere('content', 'like', "%{$term}%")
                            ->orWhere('district', 'like', "%{$term}%")
                            ->orWhereHas('category', function (Builder $catQuery) use ($term): void {
                                $catQuery->where('name', 'like', "%{$term}%")
                                    ->orWhere('name_en', 'like', "%{$term}%");
                            })
                            ->orWhereHas('tags', function (Builder $tagQuery) use ($term): void {
                                $tagQuery->where('name', 'like', "%{$term}%");
                            });
                    }
                });
            })
            ->when($filters['category'] ?? null, function (Builder $query, string $category): void {
                $query->whereHas('category', function (Builder $categoryQuery) use ($category): void {
                    $categoryQuery->where('slug', $category)->orWhere('id', $category);
                });
            })
            ->when($filters['status'] ?? null, function (Builder $query, string $status): void {
                $query->where('status', $status);
            })
            ->when($filters['district'] ?? null, function (Builder $query, string $district): void {
                $query->where('district', $district);
            })
            ->when($filters['author_id'] ?? null, function (Builder $query, int|string $authorId): void {
                $query->where('user_id', $authorId);
            });
    }
}
