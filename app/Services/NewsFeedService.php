<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Advertisement;
use App\Models\Article;
use App\Models\Category;
use App\Models\District;
use App\Models\Poll;
use App\Models\PollOption;
use App\Models\SiteSetting;
use App\Models\State;
use App\Models\WebStory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class NewsFeedService
{
    /**
     * @return array<string, mixed>
     */
    public function getHomepageData(): array
    {
        $cachedIds = Cache::remember('news_portal.homepage', now()->addMinutes(5), function (): array {
            $leadId = Article::query()
                ->published()
                ->lead()
                ->latest('published_at')
                ->value('id')
                ?? Article::query()->published()->latest('published_at')->value('id');

            $excludeIds = $leadId !== null ? [$leadId] : [];

            $featuredIds = Article::query()
                ->published()
                ->whereNotIn('id', $excludeIds)
                ->orderByDesc('is_featured')
                ->latest('published_at')
                ->take(4)
                ->pluck('id')
                ->all();

            $latestIds = Article::query()
                ->published()
                ->latest('published_at')
                ->take(12)
                ->pluck('id')
                ->all();

            $trendingIds = Article::query()
                ->published()
                ->trending()
                ->take(6)
                ->pluck('id')
                ->all();

            $videoIds = Article::query()
                ->published()
                ->whereNotNull('video_url')
                ->where('video_url', '!=', '')
                ->latest('published_at')
                ->take(6)
                ->pluck('id')
                ->all();

            return [
                'lead_id' => $leadId,
                'featured_ids' => $featuredIds,
                'latest_ids' => $latestIds,
                'trending_ids' => $trendingIds,
                'video_ids' => $videoIds,
            ];
        });

        $allIds = array_values(array_unique(array_filter(array_merge(
            [$cachedIds['lead_id']],
            $cachedIds['featured_ids'],
            $cachedIds['latest_ids'],
            $cachedIds['trending_ids'],
            $cachedIds['video_ids'],
        ))));

        $articlesById = Article::query()
            ->with(['category', 'author'])
            ->whereIn('id', $allIds)
            ->get()
            ->keyBy('id');

        $pickOrdered = static fn (array $ids): Collection => new Collection(
            collect($ids)->map(fn (int $id) => $articlesById->get($id))->filter()->values()->all()
        );

        $categorySections = Category::query()
            ->active()
            ->take(8)
            ->get()
            ->map(function (Category $category): Category {
                $category->setRelation(
                    'publishedArticles',
                    Article::query()
                        ->with(['author', 'category'])
                        ->where('category_id', $category->id)
                        ->published()
                        ->latest('published_at')
                        ->take(6)
                        ->get()
                );

                return $category;
            });

        $sidebarAd = Advertisement::query()->activeSlot('sidebar_top')->latest()->first();
        $headerAd = Advertisement::query()->activeSlot('header_banner')->latest()->first();
        $homeMidAd = Advertisement::query()->activeSlot('home_mid_banner')->latest()->first();
        $webStories = WebStory::query()->active()->take(8)->get();
        $activePoll = Poll::query()->with('options')->current()->first();
        $liveTvUrl = SiteSetting::getValue('live_tv_url');

        $biharDistricts = District::query()
            ->whereHas('state', fn ($q) => $q->where('slug', 'bihar'))
            ->pluck('name')
            ->all();

        $jharkhandDistricts = District::query()
            ->whereHas('state', fn ($q) => $q->where('slug', 'jharkhand'))
            ->pluck('name')
            ->all();

        $biharArticles = Article::query()
            ->with(['category', 'author'])
            ->published()
            ->whereIn('district', $biharDistricts)
            ->latest('published_at')
            ->take(4)
            ->get();

        $jharkhandArticles = Article::query()
            ->with(['category', 'author'])
            ->published()
            ->whereIn('district', $jharkhandDistricts)
            ->latest('published_at')
            ->take(4)
            ->get();

        $leadStory = $cachedIds['lead_id'] !== null ? $articlesById->get($cachedIds['lead_id']) : null;
        $featuredStories = $pickOrdered($cachedIds['featured_ids']);
        $heroSlides = new Collection(
            collect([$leadStory])->merge($featuredStories)->filter()->take(4)->values()->all()
        );

        return [
            'leadStory' => $leadStory,
            'heroSlides' => $heroSlides,
            'featuredStories' => $featuredStories,
            'latestStories' => $pickOrdered($cachedIds['latest_ids']),
            'trendingStories' => $pickOrdered($cachedIds['trending_ids']),
            'videoStories' => $pickOrdered($cachedIds['video_ids']),
            'categorySections' => $categorySections,
            'sidebarAd' => $sidebarAd,
            'headerAd' => $headerAd,
            'homeMidAd' => $homeMidAd,
            'webStories' => $webStories,
            'activePoll' => $activePoll,
            'liveTvUrl' => $liveTvUrl,
            'biharArticles' => $biharArticles,
            'jharkhandArticles' => $jharkhandArticles,
        ];
    }

    public function getNavCategories(): Collection
    {
        $rows = Cache::remember('news_portal.nav_categories', now()->addMinutes(15), function (): array {
            return Category::query()->nav()->get()->toArray();
        });

        return Category::hydrate($rows);
    }

    public function getBreakingTicker(): Collection
    {
        $ids = Cache::remember('news_portal.breaking_ticker', now()->addMinutes(2), function (): array {
            return Article::query()
                ->published()
                ->breaking()
                ->latest('published_at')
                ->take(10)
                ->pluck('id')
                ->all();
        });

        if ($ids === []) {
            return new Collection();
        }

        $items = Article::query()
            ->select(['id', 'title', 'slug', 'category_id', 'published_at'])
            ->with('category:id,name,slug')
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id');

        return new Collection(
            collect($ids)->map(fn (int $id) => $items->get($id))->filter()->values()->all()
        );
    }

    /**
     * @return array{category: Category, bannerArticle: ?Article, articles: LengthAwarePaginator, otherCategories: Collection, trending: Collection}
     */
    public function getCategoryFeed(string $slug, int $perPage = 12): array
    {
        $category = Category::query()->where('slug', $slug)->where('is_active', true)->firstOrFail();

        $bannerArticle = Article::query()
            ->with(['category', 'author'])
            ->where('category_id', $category->id)
            ->published()
            ->orderByDesc('is_lead')
            ->orderByDesc('is_featured')
            ->latest('published_at')
            ->first();

        $articles = Article::query()
            ->with(['category', 'author'])
            ->where('category_id', $category->id)
            ->when($bannerArticle !== null, fn ($query) => $query->whereKeyNot($bannerArticle->id))
            ->published()
            ->latest('published_at')
            ->paginate($perPage);

        $otherCategories = Category::query()
            ->sidebar()
            ->whereKeyNot($category->id)
            ->withCount(['publishedArticles'])
            ->get();

        if ($otherCategories->isEmpty()) {
            $otherCategories = Category::query()
                ->active()
                ->whereKeyNot($category->id)
                ->where('is_featured_nav', false)
                ->withCount(['publishedArticles'])
                ->get();
        }

        $trending = Article::query()
            ->with('category')
            ->published()
            ->trending()
            ->take(5)
            ->get();

        return compact('category', 'bannerArticle', 'articles', 'otherCategories', 'trending');
    }

    /**
     * @return array{article: Article, related: Collection, trending: Collection, comments: Collection}
     */
    public function getArticleDetail(string $slug): array
    {
        $article = Article::query()
            ->with(['category', 'author', 'tags'])
            ->where('slug', $slug)
            ->published()
            ->firstOrFail();

        $related = Article::query()
            ->with(['category', 'author'])
            ->where('category_id', $article->category_id)
            ->whereKeyNot($article->id)
            ->published()
            ->latest('published_at')
            ->take(4)
            ->get();

        $trending = Article::query()
            ->with('category')
            ->whereKeyNot($article->id)
            ->published()
            ->trending()
            ->take(5)
            ->get();

        $comments = $article->comments()->approved()->take(25)->get();
        $articleInlineAd = Advertisement::query()->activeSlot('article_inline')->latest()->first();

        return compact('article', 'related', 'trending', 'comments', 'articleInlineAd');
    }

    public function votePoll(PollOption $option): PollOption
    {
        $option->increment('votes_count');

        return $option->fresh();
    }

    public function reactToArticle(Article $article, string $type, ?string $previousType = null): array
    {
        $columnMap = [
            'like' => 'reactions_like',
            'love' => 'reactions_love',
            'wow' => 'reactions_wow',
        ];

        $newCol = $columnMap[$type] ?? 'reactions_like';
        $activeReaction = $type;

        if ($previousType === $type) {
            if ($article->{$newCol} > 0) {
                $article->decrement($newCol);
            }
            $activeReaction = null;
        } else {
            if ($previousType !== null && isset($columnMap[$previousType])) {
                $oldCol = $columnMap[$previousType];
                if ($article->{$oldCol} > 0) {
                    $article->decrement($oldCol);
                }
            }
            $article->increment($newCol);
        }

        return [
            'article' => $article->fresh(),
            'user_reaction' => $activeReaction,
        ];
    }

    public function searchArticles(?string $query, ?string $district = null, int $perPage = 12): LengthAwarePaginator
    {
        return Article::query()
            ->with(['category', 'author'])
            ->published()
            ->filter([
                'search' => $query,
                'district' => $district,
            ])
            ->latest('published_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * @return array<int, string>
     */
    public function getPopularDistricts(): array
    {
        return Cache::remember('news_portal.popular_districts', now()->addMinutes(30), function (): array {
            $popular = District::query()->popular()->pluck('name')->all();

            return $popular !== [] ? $popular : District::query()->active()->take(10)->pluck('name')->all();
        });
    }

    /**
     * @return array<int, array{name: string, name_en: string, districts: array<int, string>}>
     */
    public function getStatesWithDistricts(): array
    {
        return Cache::remember('news_portal.states_with_districts', now()->addMinutes(30), function (): array {
            return State::query()
                ->active()
                ->with(['districts' => fn ($q) => $q->active()])
                ->get()
                ->map(fn (State $state): array => [
                    'name' => $state->name,
                    'name_en' => $state->name_en,
                    'districts' => $state->districts->pluck('name')->all(),
                ])
                ->all();
        });
    }
}
