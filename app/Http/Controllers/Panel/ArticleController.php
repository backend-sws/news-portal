<?php

declare(strict_types=1);

namespace App\Http\Controllers\Panel;

use App\Enums\ArticleStatus;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Services\ArticleService;
use App\Services\CategoryService;
use App\Services\NewsFeedService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function __construct(
        private readonly ArticleService $articleService,
        private readonly CategoryService $categoryService,
        private readonly NewsFeedService $newsFeedService,
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'category', 'status', 'district', 'author_id']);
        $user = $request->user();

        return view('panel.articles.index', [
            'articles' => $this->articleService->paginateForPanel($user, $filters),
            'categories' => $this->categoryService->listAll(),
            'districts' => $this->newsFeedService->getPopularDistricts(),
            'authors' => $user->canPublishDirectly() ? \App\Models\User::query()->where('application_status', 'approved')->orderBy('name')->get(['id', 'name']) : collect(),
            'statuses' => ArticleStatus::cases(),
            'filters' => $filters,
            'kpis' => $this->buildArticleKpis($user),
        ]);
    }

    public function reviewQueue(Request $request): View
    {
        $filters = array_merge(
            $request->only(['search', 'category', 'district', 'author_id']),
            ['status' => ArticleStatus::PendingReview->value]
        );
        $user = $request->user();

        return view('panel.articles.index', [
            'articles' => $this->articleService->paginateForPanel($user, $filters),
            'categories' => $this->categoryService->listAll(),
            'districts' => $this->newsFeedService->getPopularDistricts(),
            'authors' => \App\Models\User::query()->where('application_status', 'approved')->orderBy('name')->get(['id', 'name']),
            'statuses' => ArticleStatus::cases(),
            'filters' => $filters,
            'pageTitle' => 'Editorial Approval Queue',
            'kpis' => $this->buildArticleKpis($user),
        ]);
    }

    /**
     * @return array{total: int, published: int, pending: int, views: int}
     */
    private function buildArticleKpis(\App\Models\User $user): array
    {
        $base = Article::query()->accessibleBy($user);

        return [
            'total' => (clone $base)->count(),
            'published' => (clone $base)->where('status', ArticleStatus::Published->value)->count(),
            'pending' => (clone $base)->where('status', ArticleStatus::PendingReview->value)->count(),
            'views' => (int) (clone $base)->sum('views_count'),
        ];
    }

    public function create(): View
    {
        return view('panel.articles.form', [
            'article' => new Article(),
            'categories' => $this->categoryService->listAll(),
            'districts' => $this->newsFeedService->getPopularDistricts(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateArticle($request);

        $article = $this->articleService->createArticle(
            $request->user(),
            $data,
            $request->file('featured_image'),
            $request->file('audio_file')
        );

        return redirect()->route('panel.articles.index')
            ->with('success', "Article \"{$article->title}\" saved ({$article->status->label()}).");
    }

    public function edit(Request $request, Article $article): View
    {
        if (! $article->canBeEditedBy($request->user())) {
            abort(403, 'You can only edit your own articles.');
        }

        return view('panel.articles.form', [
            'article' => $article->load('tags'),
            'categories' => $this->categoryService->listAll(),
            'districts' => $this->newsFeedService->getPopularDistricts(),
        ]);
    }

    public function preview(Request $request, Article $article): View
    {
        if (! $article->canBeViewedInPanelBy($request->user())) {
            abort(403, 'You cannot preview this article.');
        }

        $article->load(['category', 'author', 'tags']);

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
            ->published()
            ->trending()
            ->take(5)
            ->get();

        return view('portal.article', [
            'article' => $article,
            'related' => $related,
            'trending' => $trending,
            'comments' => $article->comments()->approved()->take(25)->get(),
            'isPreview' => true,
        ]);
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        if (! $article->canBeEditedBy($request->user())) {
            abort(403, 'You can only edit your own articles.');
        }

        $data = $this->validateArticle($request, $article);

        $updated = $this->articleService->updateArticle(
            $article,
            $request->user(),
            $data,
            $request->file('featured_image'),
            $request->file('audio_file')
        );

        return redirect()->route('panel.articles.index')
            ->with('success', "Article \"{$updated->title}\" updated ({$updated->status->label()}).");
    }

    public function publish(Request $request, Article $article): RedirectResponse
    {
        if (! $article->canBePublishedBy($request->user())) {
            abort(403, 'Only Editors and Admins can publish articles.');
        }

        $this->articleService->publishArticle($article, $request->user());

        return back()->with('success', "Article \"{$article->title}\" is now live!");
    }

    public function reject(Request $request, Article $article): RedirectResponse
    {
        if (! $article->canBePublishedBy($request->user())) {
            abort(403, 'Only Editors and Admins can reject articles.');
        }

        $data = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        $this->articleService->rejectArticle($article, $data['rejection_reason']);

        return back()->with('success', "Article \"{$article->title}\" returned to author for revision.");
    }

    public function uploadEditorImage(Request $request): JsonResponse
    {
        $request->validate([
            'upload' => ['required', 'image', 'max:4096'],
        ]);

        $url = $this->articleService->uploadEditorImage($request->file('upload'));

        return response()->json(['url' => $url]);
    }

    public function archive(Request $request, Article $article): RedirectResponse
    {
        if (! $article->canBePublishedBy($request->user())) {
            abort(403, 'Only Editors and Admins can archive articles.');
        }

        $this->articleService->archiveArticle($article);

        return back()->with('success', "Article \"{$article->title}\" archived.");
    }

    public function destroy(Request $request, Article $article): RedirectResponse
    {
        if (! $article->canBeDeletedBy($request->user())) {
            abort(403, 'You do not have permission to delete this article.');
        }

        $this->articleService->deleteArticle($article);

        return redirect()->route('panel.articles.index')
            ->with('success', 'Article deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateArticle(Request $request, ?Article $article = null): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'featured_image' => ['nullable', 'image', 'max:4096'],
            'featured_image_url' => ['nullable', 'url', 'max:500'],
            'image_caption' => ['nullable', 'string', 'max:255'],
            'district' => ['nullable', 'string', 'max:80'],
            'video_url' => ['nullable', 'url', 'max:500'],
            'audio_file' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a,aac', 'max:20480'],
            'audio_url' => ['nullable', 'url', 'max:500'],
            'remove_audio' => ['nullable', 'boolean'],
            'tags' => ['nullable', 'string', 'max:255'],
            'action' => ['nullable', 'string', 'in:draft,pending_review,publish,archived'],
            'is_breaking' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'is_lead' => ['nullable', 'boolean'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'share_message' => ['nullable', 'string', 'max:500'],
        ]);
    }
}
