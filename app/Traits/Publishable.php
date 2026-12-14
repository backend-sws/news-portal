<?php

declare(strict_types=1);

namespace App\Traits;

use App\Enums\ArticleStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

trait Publishable
{
    public function isPublished(): bool
    {
        $status = $this->status instanceof ArticleStatus ? $this->status : ArticleStatus::tryFrom((string) $this->status);

        return $status === ArticleStatus::Published && $this->published_at !== null;
    }

    public function isPendingReview(): bool
    {
        $status = $this->status instanceof ArticleStatus ? $this->status : ArticleStatus::tryFrom((string) $this->status);

        return $status === ArticleStatus::PendingReview;
    }

    public function publish(?User $approver = null): bool
    {
        $this->status = ArticleStatus::Published;
        $this->published_at = $this->published_at ?? now();

        if ($approver !== null) {
            $this->approved_by = $approver->id;
        }

        return $this->save();
    }

    public function submitForReview(): bool
    {
        $this->status = ArticleStatus::PendingReview;

        return $this->save();
    }

    public function archive(): bool
    {
        $this->status = ArticleStatus::Archived;

        return $this->save();
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', ArticleStatus::Published->value)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopePendingReview(Builder $query): Builder
    {
        return $query->where('status', ArticleStatus::PendingReview->value);
    }

    public function scopeBreaking(Builder $query): Builder
    {
        return $query->where('is_breaking', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeLead(Builder $query): Builder
    {
        return $query->where('is_lead', true);
    }

    public function scopeTrending(Builder $query): Builder
    {
        return $query->orderByDesc('views_count')->orderByDesc('published_at');
    }
}
