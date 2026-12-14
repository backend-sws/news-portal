<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class CategoryService
{
    public function listAll(): Collection
    {
        return Category::query()
            ->withCount('articles')
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function paginateFiltered(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return Category::query()
            ->withCount('articles')
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('name_en', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->when($filters['placement'] ?? null, function (Builder $query, string $placement): void {
                match ($placement) {
                    'header' => $query->where('is_featured_nav', true),
                    'sidebar' => $query->where('show_in_sidebar', true),
                    'active' => $query->where('is_active', true),
                    'hidden' => $query->where('is_active', false),
                    default => null,
                };
            })
            ->orderBy('sort_order')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Category
    {
        return Category::query()->create([
            'name' => $data['name'],
            'name_en' => $data['name_en'] ?? $data['name'],
            'description' => $data['description'] ?? null,
            'color' => $data['color'] ?? '#C8102E',
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_featured_nav' => (bool) ($data['is_featured_nav'] ?? false),
            'show_in_sidebar' => (bool) ($data['show_in_sidebar'] ?? false),
            'is_active' => (bool) ($data['is_active'] ?? true),
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Category $category, array $data): Category
    {
        $category->update([
            'name' => $data['name'],
            'name_en' => $data['name_en'] ?? $category->name_en,
            'description' => $data['description'] ?? null,
            'color' => $data['color'] ?? '#C8102E',
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_featured_nav' => (bool) ($data['is_featured_nav'] ?? false),
            'show_in_sidebar' => (bool) ($data['show_in_sidebar'] ?? false),
            'is_active' => (bool) ($data['is_active'] ?? true),
        ]);

        return $category->fresh();
    }

    public function toggleFlag(Category $category, string $field): Category
    {
        if (in_array($field, ['is_featured_nav', 'show_in_sidebar', 'is_active'], true)) {
            $category->update([$field => ! $category->getAttribute($field)]);
        }

        return $category->fresh();
    }

    public function delete(Category $category): bool
    {
        if ($category->articles()->exists()) {
            return false;
        }

        return (bool) $category->delete();
    }
}
