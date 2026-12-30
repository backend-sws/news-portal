<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ArticleStatus;
use App\Traits\Authorizable;
use App\Traits\Cacheable;
use App\Traits\Filterable;
use App\Traits\HasSlug;
use App\Traits\Publishable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'user_id',
    'category_id',
    'approved_by',
    'title',
    'slug',
    'excerpt',
    'content',
    'featured_image',
    'image_caption',
    'district',
    'video_url',
    'audio_url',
    'status',
    'rejection_reason',
    'is_breaking',
    'is_featured',
    'is_lead',
    'views_count',
    'reactions_like',
    'reactions_love',
    'reactions_wow',
    'reading_time',
    'total_read_seconds',
    'published_at',
    'scheduled_at',
    'meta_title',
    'meta_description',
    'share_message',
])]
class Article extends Model
{
    use Authorizable, Cacheable, Filterable, HasFactory, HasSlug, Publishable, SoftDeletes;

    protected function casts(): array
    {
        return [
            'status' => ArticleStatus::class,
            'is_breaking' => 'boolean',
            'is_featured' => 'boolean',
            'is_lead' => 'boolean',
            'views_count' => 'integer',
            'reading_time' => 'integer',
            'total_read_seconds' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function comments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function getImageUrlAttribute(): string
    {
        return \App\Services\MediaStorageService::url($this->featured_image)
            ?? 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=1200&q=80';
    }

    public function getAudioStreamUrlAttribute(): ?string
    {
        return \App\Services\MediaStorageService::url($this->audio_url);
    }

    public function getEmbedVideoUrlAttribute(): ?string
    {
        if (empty($this->video_url)) {
            return null;
        }

        $url = trim((string) $this->video_url);

        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{6,})/', $url, $matches)) {
            return 'https://www.youtube.com/embed/'.$matches[1].'?rel=0&modestbranding=1';
        }

        if (preg_match('/vimeo\.com\/(\d+)/', $url, $matches)) {
            return 'https://player.vimeo.com/video/'.$matches[1];
        }

        return $url;
    }

    public function isDirectVideoFile(): bool
    {
        if (empty($this->video_url)) {
            return false;
        }

        return (bool) preg_match('/\.(mp4|webm|ogg)(\?.*)?$/i', (string) $this->video_url);
    }

    public function getTotalReadMinutesAttribute(): int
    {
        if ($this->total_read_seconds > 0) {
            return max(1, (int) round($this->total_read_seconds / 60));
        }

        return $this->views_count * max(1, $this->reading_time);
    }

    public function getShareTextAttribute(): string
    {
        $custom = trim((string) ($this->share_message ?? ''));

        return $custom !== '' ? $custom : (string) $this->title;
    }

    public function getAvgReadMinutesAttribute(): string
    {
        if ($this->views_count > 0 && $this->total_read_seconds > 0) {
            return number_format(max(0.5, ($this->total_read_seconds / $this->views_count) / 60), 1);
        }

        return (string) max(1, $this->reading_time);
    }
}
