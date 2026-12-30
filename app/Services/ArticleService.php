<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleService
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function paginateForPanel(User $user, array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        return Article::query()
            ->with(['category', 'author', 'approver'])
            ->accessibleBy($user)
            ->filter($filters)
            ->latest('updated_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createArticle(User $author, array $data, ?UploadedFile $image = null, ?UploadedFile $audio = null): Article
    {
        return DB::transaction(function () use ($author, $data, $image, $audio): Article {
            $status = $this->resolveTargetStatus($author, $data['action'] ?? 'draft');
            $imagePath = $image !== null ? MediaStorageService::store($image, 'articles') : ($data['featured_image_url'] ?? null);
            $audioPath = $audio !== null ? MediaStorageService::store($audio, 'articles/audio') : ($data['audio_url'] ?? null);

            $cleanContent = $this->sanitizeHtml((string) $data['content']);
            $customSlug = trim((string) ($data['slug'] ?? ''));

            $articleModel = new Article();
            $resolvedSlug = $customSlug !== ''
                ? $articleModel->generateUniqueSlug($customSlug)
                : null;

            $article = Article::query()->create([
                'user_id' => $author->id,
                'category_id' => $data['category_id'],
                'approved_by' => $status === ArticleStatus::Published ? $author->id : null,
                'title' => $data['title'],
                'slug' => $resolvedSlug,
                'excerpt' => $data['excerpt'] ?? Str::limit(strip_tags($cleanContent), 180),
                'content' => $cleanContent,
                'featured_image' => $imagePath,
                'image_caption' => $data['image_caption'] ?? null,
                'district' => $data['district'] ?? $author->district,
                'video_url' => $data['video_url'] ?? null,
                'audio_url' => $audioPath,
                'status' => $status,
                'is_breaking' => $author->canPublishDirectly() ? (bool) ($data['is_breaking'] ?? false) : false,
                'is_featured' => $author->canPublishDirectly() ? (bool) ($data['is_featured'] ?? false) : false,
                'is_lead' => $author->canPublishDirectly() ? (bool) ($data['is_lead'] ?? false) : false,
                'reading_time' => $this->estimateReadingTime($cleanContent),
                'published_at' => $status === ArticleStatus::Published ? now() : null,
                'meta_title' => $data['meta_title'] ?? $data['title'],
                'meta_description' => $data['meta_description'] ?? ($data['excerpt'] ?? null),
                'share_message' => $data['share_message'] ?? null,
            ]);

            if ($article->is_lead && $status === ArticleStatus::Published) {
                Article::query()->whereKeyNot($article->id)->where('is_lead', true)->update(['is_lead' => false]);
            }

            $this->syncTags($article, $data['tags'] ?? '');

            return $article->load(['category', 'author', 'tags']);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateArticle(Article $article, User $actor, array $data, ?UploadedFile $image = null, ?UploadedFile $audio = null): Article
    {
        return DB::transaction(function () use ($article, $actor, $data, $image, $audio): Article {
            $status = $this->resolveTargetStatus($actor, $data['action'] ?? $article->status->value);

            $imagePath = $article->featured_image;
            if ($image !== null) {
                MediaStorageService::delete($article->featured_image);
                $imagePath = MediaStorageService::store($image, 'articles');
            } elseif (! empty($data['featured_image_url'])) {
                $imagePath = $data['featured_image_url'];
            }

            $audioPath = $article->audio_url;
            if (! empty($data['remove_audio'])) {
                MediaStorageService::delete($article->audio_url);
                $audioPath = null;
            } elseif ($audio !== null) {
                MediaStorageService::delete($article->audio_url);
                $audioPath = MediaStorageService::store($audio, 'articles/audio');
            } elseif (array_key_exists('audio_url', $data) && $data['audio_url'] !== null) {
                $audioPath = $data['audio_url'];
            }

            $cleanContent = $this->sanitizeHtml((string) $data['content']);
            $customSlug = trim((string) ($data['slug'] ?? ''));
            $resolvedSlug = $customSlug !== ''
                ? ($customSlug === $article->slug ? $article->slug : $article->generateUniqueSlug($customSlug))
                : $article->slug;

            $payload = [
                'category_id' => $data['category_id'],
                'title' => $data['title'],
                'slug' => $resolvedSlug,
                'excerpt' => $data['excerpt'] ?? Str::limit(strip_tags($cleanContent), 180),
                'content' => $cleanContent,
                'featured_image' => $imagePath,
                'image_caption' => $data['image_caption'] ?? null,
                'district' => $data['district'] ?? $article->district,
                'video_url' => $data['video_url'] ?? null,
                'audio_url' => $audioPath,
                'status' => $status,
                'rejection_reason' => $status === ArticleStatus::PendingReview || $status === ArticleStatus::Published ? null : $article->rejection_reason,
                'reading_time' => $this->estimateReadingTime($cleanContent),
                'meta_title' => $data['meta_title'] ?? $data['title'],
                'meta_description' => $data['meta_description'] ?? ($data['excerpt'] ?? null),
                'share_message' => $data['share_message'] ?? null,
            ];

            if ($actor->canPublishDirectly()) {
                $payload['is_breaking'] = (bool) ($data['is_breaking'] ?? false);
                $payload['is_featured'] = (bool) ($data['is_featured'] ?? false);
                $payload['is_lead'] = (bool) ($data['is_lead'] ?? false);

                if ($status === ArticleStatus::Published) {
                    $payload['published_at'] = $article->published_at ?? now();
                    $payload['approved_by'] = $article->approved_by ?? $actor->id;
                }
            }

            $article->update($payload);

            if ($article->is_lead && $article->status === ArticleStatus::Published) {
                Article::query()->whereKeyNot($article->id)->where('is_lead', true)->update(['is_lead' => false]);
            }

            $this->syncTags($article, $data['tags'] ?? '');

            return $article->fresh(['category', 'author', 'tags']);
        });
    }

    public function publishArticle(Article $article, User $editor): Article
    {
        $article->rejection_reason = null;
        $article->publish($editor);

        return $article->fresh();
    }

    public function rejectArticle(Article $article, string $reason): Article
    {
        $article->update([
            'status' => ArticleStatus::Rejected,
            'rejection_reason' => $reason,
        ]);

        return $article->fresh();
    }

    public function uploadEditorImage(UploadedFile $image): string
    {
        $path = MediaStorageService::store($image, 'articles/inline');

        return MediaStorageService::url($path) ?? '';
    }

    private function sanitizeHtml(string $html): string
    {
        $allowedTags = '<p><h2><h3><h4><h5><strong><b><em><i><u><s><blockquote><ul><ol><li><a><img><table><thead><tbody><tr><th><td><figure><figcaption><br><hr>';

        return trim(strip_tags($html, $allowedTags));
    }

    public function archiveArticle(Article $article): Article
    {
        $article->archive();

        return $article->fresh();
    }

    public function deleteArticle(Article $article): void
    {
        MediaStorageService::delete($article->featured_image);
        MediaStorageService::delete($article->audio_url);
        $article->delete();
    }

    public function recordView(Article $article): void
    {
        $article->increment('views_count');
    }

    private function resolveTargetStatus(User $user, string $action): ArticleStatus
    {
        return match ($action) {
            'publish' => $user->canPublishDirectly() ? ArticleStatus::Published : ArticleStatus::PendingReview,
            'pending_review', 'review' => ArticleStatus::PendingReview,
            'archived', 'archive' => $user->canPublishDirectly() ? ArticleStatus::Archived : ArticleStatus::Draft,
            default => ArticleStatus::Draft,
        };
    }

    private function storeFeaturedImage(UploadedFile $image): string
    {
        return $image->store('articles', 'public');
    }

    private function deleteLocalImage(?string $path): void
    {
        if (! empty($path) && ! str_starts_with($path, 'http') && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    private function estimateReadingTime(string $content): int
    {
        $wordCount = count(preg_split('/\s+/u', trim(strip_tags($content))) ?: []);

        return max(1, (int) ceil($wordCount / 200));
    }

    private function syncTags(Article $article, string $rawTags): void
    {
        $tagNames = collect(explode(',', $rawTags))
            ->map(fn (string $tag): string => trim($tag))
            ->filter()
            ->unique()
            ->take(10);

        if ($tagNames->isEmpty()) {
            $article->tags()->sync([]);

            return;
        }

        $tagIds = $tagNames->map(function (string $name): int {
            $tag = Tag::query()->firstOrCreate(
                ['name' => $name],
                ['slug' => (new Tag())->generateUniqueSlug($name)]
            );

            return $tag->id;
        })->all();

        $article->tags()->sync($tagIds);
    }
}
