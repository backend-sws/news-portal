<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    /**
     * @return array<string, mixed>
     */
    public function getPanelStats(User $user): array
    {
        $baseQuery = Article::query()->accessibleBy($user);

        $stats = [
            'total_articles' => (clone $baseQuery)->count(),
            'published_articles' => (clone $baseQuery)->where('status', ArticleStatus::Published->value)->count(),
            'pending_review' => (clone $baseQuery)->where('status', ArticleStatus::PendingReview->value)->count(),
            'rejected_articles' => (clone $baseQuery)->where('status', ArticleStatus::Rejected->value)->count(),
            'draft_articles' => (clone $baseQuery)->where('status', ArticleStatus::Draft->value)->count(),
            'total_views' => (int) (clone $baseQuery)->sum('views_count'),
            'total_reactions' => (int) (clone $baseQuery)->sum(DB::raw('reactions_like + reactions_love + reactions_wow')),
            'total_read_minutes' => max(1, (int) round(((int) (clone $baseQuery)->sum('total_read_seconds')) / 60)),
        ];

        $recentArticles = (clone $baseQuery)
            ->with(['category', 'author'])
            ->latest('updated_at')
            ->take(6)
            ->get();

        $pendingQueue = $user->canPublishDirectly()
            ? Article::query()
                ->with(['category', 'author'])
                ->pendingReview()
                ->latest('updated_at')
                ->take(8)
                ->get()
            : collect();

        $trendingArticles = (clone $baseQuery)
            ->with(['category', 'author'])
            ->published()
            ->trending()
            ->take(5)
            ->get();

        $categoryAnalytics = Category::query()
            ->active()
            ->withCount(['articles' => fn ($q) => $q->accessibleBy($user)->where('status', ArticleStatus::Published->value)])
            ->withSum(['articles' => fn ($q) => $q->accessibleBy($user)->where('status', ArticleStatus::Published->value)], 'views_count')
            ->get()
            ->sortByDesc('articles_sum_views_count')
            ->take(6)
            ->values();

        $districtAnalytics = (clone $baseQuery)
            ->select('district', DB::raw('COUNT(*) as total_stories'), DB::raw('SUM(views_count) as total_views'))
            ->whereNotNull('district')
            ->where('district', '!=', '')
            ->groupBy('district')
            ->orderByDesc('total_views')
            ->take(6)
            ->get();

        $extra = [];

        if ($user->isAdmin()) {
            $extra['total_users'] = User::query()->where('application_status', 'approved')->count();
            $extra['active_authors'] = User::query()->where('application_status', 'approved')->activeStaff()->count();
            $extra['pending_applications'] = User::query()->where('application_status', 'pending')->count();
            $extra['pending_comments'] = Comment::query()->where('is_approved', false)->count();
            $extra['total_categories'] = Category::query()->count();
            $extra['top_authors'] = User::query()
                ->where('application_status', 'approved')
                ->withCount('articles')
                ->withSum('articles', 'views_count')
                ->orderByDesc('articles_sum_views_count')
                ->take(5)
                ->get();
        }

        return [
            'stats' => $stats,
            'recentArticles' => $recentArticles,
            'pendingQueue' => $pendingQueue,
            'trendingArticles' => $trendingArticles,
            'categoryAnalytics' => $categoryAnalytics,
            'districtAnalytics' => $districtAnalytics,
            'extra' => $extra,
        ];
    }
}
