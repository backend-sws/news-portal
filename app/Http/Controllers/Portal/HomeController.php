<?php

declare(strict_types=1);

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Comment;
use App\Models\PollOption;
use App\Models\User;
use App\Services\ArticleService;
use App\Services\NewsFeedService;
use App\Services\YouTubeFeedService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly NewsFeedService $newsFeedService,
        private readonly ArticleService $articleService,
        private readonly YouTubeFeedService $youtubeFeedService,
    ) {}

    public function index(): View
    {
        return view('portal.home', array_merge(
            $this->newsFeedService->getHomepageData(),
            ['youtubeVideos' => $this->youtubeFeedService->getLatestVideos(24)]
        ));
    }

    public function category(string $slug): View
    {
        return view('portal.category', $this->newsFeedService->getCategoryFeed($slug));
    }

    public function show(string $slug): View
    {
        $data = $this->newsFeedService->getArticleDetail($slug);
        $this->articleService->recordView($data['article']);

        return view('portal.article', $data);
    }

    public function search(Request $request): View
    {
        $query = $request->string('q')->toString();
        $district = $request->string('district')->toString() ?: null;

        return view('portal.search', [
            'query' => $query,
            'district' => $district,
            'articles' => $this->newsFeedService->searchArticles($query, $district),
            'districts' => $this->newsFeedService->getPopularDistricts(),
        ]);
    }

    public function author(User $user): View
    {
        $articles = $user->articles()
            ->with(['category'])
            ->published()
            ->latest('published_at')
            ->paginate(12);

        return view('portal.author', [
            'author' => $user,
            'articles' => $articles,
        ]);
    }

    public function votePoll(Request $request, PollOption $option): JsonResponse|RedirectResponse
    {
        $poll = $option->poll()->with('options')->firstOrFail();
        $sessionKey = "voted_poll_{$poll->id}";

        if ($request->session()->has($sessionKey)) {
            $votedId = (int) $request->session()->get($sessionKey);

            if ($request->expectsJson()) {
                return response()->json([
                    'already_voted' => true,
                    'message' => 'आप इस पोल में पहले ही वोट दे चुके हैं।',
                    'voted_option_id' => $votedId,
                    'total_votes' => $poll->totalVotes(),
                    'options' => $this->formatPollOptions($poll),
                ]);
            }

            return back()->with('success', 'आप इस पोल में पहले ही वोट दे चुके हैं।');
        }

        $this->newsFeedService->votePoll($option);
        $request->session()->put($sessionKey, $option->id);
        $poll->refresh()->load('options');

        if ($request->expectsJson()) {
            return response()->json([
                'already_voted' => false,
                'message' => 'आपका वोट सफलतापूर्वक दर्ज हो गया है!',
                'voted_option_id' => $option->id,
                'total_votes' => $poll->totalVotes(),
                'options' => $this->formatPollOptions($poll),
            ]);
        }

        return back()->with('success', 'आपका वोट दर्ज कर लिया गया है!');
    }

    /**
     * @return array<int, array{id: int, label: string, votes_count: int, percentage: int}>
     */
    private function formatPollOptions(\App\Models\Poll $poll): array
    {
        $total = max(1, $poll->totalVotes());

        return $poll->options->map(fn (PollOption $opt): array => [
            'id' => $opt->id,
            'label' => $opt->label,
            'votes_count' => $opt->votes_count,
            'percentage' => (int) round(($opt->votes_count / $total) * 100),
        ])->values()->all();
    }

    public function react(Request $request, Article $article): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:like,love,wow'],
        ]);

        $sessionKey = "reacted_article_{$article->id}";
        $previous = $request->session()->get($sessionKey);

        $result = $this->newsFeedService->reactToArticle($article, $data['type'], is_string($previous) ? $previous : null);

        if ($result['user_reaction'] === null) {
            $request->session()->forget($sessionKey);
        } else {
            $request->session()->put($sessionKey, $result['user_reaction']);
        }

        /** @var Article $updated */
        $updated = $result['article'];

        if ($request->expectsJson()) {
            return response()->json([
                'reactions_like' => $updated->reactions_like,
                'reactions_love' => $updated->reactions_love,
                'reactions_wow' => $updated->reactions_wow,
                'user_reaction' => $result['user_reaction'],
            ]);
        }

        return back();
    }

    public function storeComment(Request $request, Article $article): RedirectResponse
    {
        $data = $request->validate([
            'author_name' => ['required', 'string', 'max:100'],
            'author_email' => ['nullable', 'email', 'max:150'],
            'body' => ['required', 'string', 'max:800'],
        ]);

        Comment::query()->create([
            'article_id' => $article->id,
            'author_name' => $data['author_name'],
            'author_email' => $data['author_email'] ?? null,
            'body' => $data['body'],
            'is_approved' => false,
        ]);

        return back()->with('success', 'आपकी टिप्पणी प्राप्त हुई। एडमिन की स्वीकृति के बाद यह दिखाई देगी।');
    }

    public function readPing(Request $request, Article $article): JsonResponse
    {
        $seconds = min(120, max(5, (int) $request->input('seconds', 10)));
        $article->increment('total_read_seconds', $seconds);

        return response()->json(['ok' => true]);
    }
}
