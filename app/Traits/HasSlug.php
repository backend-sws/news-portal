<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

trait HasSlug
{
    public static function bootHasSlug(): void
    {
        static::creating(function (Model $model): void {
            if (empty($model->slug)) {
                $sourceField = method_exists($model, 'slugSourceField') ? $model->slugSourceField() : 'title';
                $model->slug = $model->generateUniqueSlug((string) $model->getAttribute($sourceField));
            }
        });

        static::updating(function (Model $model): void {
            $sourceField = method_exists($model, 'slugSourceField') ? $model->slugSourceField() : 'title';

            if ($model->isDirty($sourceField) && empty($model->slug)) {
                $model->slug = $model->generateUniqueSlug((string) $model->getAttribute($sourceField));
            }
        });
    }

    public function generateUniqueSlug(string $value): string
    {
        $baseSlug = Str::slug($value);

        if ($baseSlug === '') {
            $baseSlug = 'news-'.Str::lower(Str::random(8));
        }

        $slug = $baseSlug;
        $counter = 1;

        while (static::query()
            ->where('slug', $slug)
            ->when($this->exists, fn ($query) => $query->whereKeyNot($this->getKey()))
            ->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
