@extends('layouts.panel')

@section('heading', $user->role->label() . ' Dashboard & Analytics')

@section('content')
    <!-- Primary KPI Cards -->
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4 mb-6">
        <div class="bg-white border hairline-border border-t-4 border-t-[#121212] p-4 shadow-xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#666666]">Total News</p>
            <p class="font-editorial text-3xl font-extrabold text-[#121212] mt-1">{{ number_format($stats['total_articles']) }}</p>
            <p class="text-[11px] text-slate-400 mt-1">All tracked stories</p>
        </div>

        <div class="bg-white border hairline-border border-t-4 border-t-emerald-600 p-4 shadow-xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Published</p>
            <p class="font-editorial text-3xl font-extrabold text-emerald-700 mt-1">{{ number_format($stats['published_articles']) }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Live on portal</p>
        </div>

        <div class="bg-white border hairline-border border-t-4 border-t-amber-500 p-4 shadow-xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Pending Approval</p>
            <p class="font-editorial text-3xl font-extrabold text-amber-700 mt-1">{{ number_format($stats['pending_review']) }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Awaiting review</p>
        </div>

        <div class="bg-white border hairline-border border-t-4 border-t-rose-600 p-4 shadow-xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-rose-700">Needs Revision</p>
            <p class="font-editorial text-3xl font-extrabold text-rose-700 mt-1">{{ number_format($stats['rejected_articles']) }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Returned to author</p>
        </div>

        <div class="bg-white border hairline-border border-t-4 border-t-[#ce0f2e] p-4 shadow-xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#ce0f2e]">Total Views</p>
            <p class="font-editorial text-3xl font-extrabold text-[#ce0f2e] mt-1">{{ number_format($stats['total_views']) }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Cumulative reads</p>
        </div>

        <div class="bg-white border hairline-border border-t-4 border-t-indigo-600 p-4 shadow-xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-indigo-700">Reactions</p>
            <p class="font-editorial text-3xl font-extrabold text-indigo-700 mt-1">{{ number_format($stats['total_reactions']) }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Reader engagement</p>
        </div>
    </div>

    <!-- Admin Control Summary Strip -->
    @if($user->isAdmin() && ! empty($extra))
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <a href="{{ route('panel.users.applications') }}" class="bg-[#121212] text-white p-4 border-l-4 border-amber-400 hover:bg-slate-900 transition flex items-center justify-between">
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-white/60 font-semibold">Author Applications</p>
                    <p class="text-xl font-extrabold mt-0.5 text-amber-400">{{ $extra['pending_applications'] }} Pending</p>
                </div>
                <span class="text-xs font-bold text-white/80">Review →</span>
            </a>
            <a href="{{ route('panel.users.index') }}" class="bg-[#121212] text-white p-4 border-l-4 border-emerald-500 hover:bg-slate-900 transition flex items-center justify-between">
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-white/60 font-semibold">Active Authors &amp; Staff</p>
                    <p class="text-xl font-extrabold mt-0.5">{{ $extra['active_authors'] }} / {{ $extra['total_users'] }}</p>
                </div>
                <span class="text-xs font-bold text-white/80">Manage →</span>
            </a>
            <a href="{{ route('panel.comments.index') }}" class="bg-[#121212] text-white p-4 border-l-4 border-[#ce0f2e] hover:bg-slate-900 transition flex items-center justify-between">
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-white/60 font-semibold">Comments Moderation</p>
                    <p class="text-xl font-extrabold mt-0.5">{{ $extra['pending_comments'] }} Pending</p>
                </div>
                <span class="text-xs font-bold text-white/80">Moderate →</span>
            </a>
            <a href="{{ route('panel.categories.index') }}" class="bg-[#121212] text-white p-4 border-l-4 border-indigo-400 hover:bg-slate-900 transition flex items-center justify-between">
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-white/60 font-semibold">Categories &amp; Menu</p>
                    <p class="text-xl font-extrabold mt-0.5">{{ $extra['total_categories'] }} Active</p>
                </div>
                <span class="text-xs font-bold text-white/80">Configure →</span>
            </a>
        </div>
    @endif

    <!-- Pending Approval Queue -->
    @if($pendingQueue->isNotEmpty())
        <div class="bg-white border border-amber-300 shadow-xs mb-6">
            <div class="px-5 py-3.5 bg-amber-50 border-b border-amber-200 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 bg-amber-500"></span>
                    <h2 class="font-bold text-amber-950 text-sm uppercase tracking-wider">News Awaiting Approval ({{ $pendingQueue->count() }})</h2>
                </div>
                <a href="{{ route('panel.articles.review-queue') }}" class="text-xs font-bold text-amber-900 hover:underline">Open Full Queue →</a>
            </div>
            <div class="divide-y hairline-border">
                @foreach($pendingQueue as $pending)
                    <div class="p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="min-w-0">
                            <a href="{{ route('panel.articles.edit', $pending) }}" class="text-sm font-bold text-[#121212] hover:text-[#ce0f2e] line-clamp-1">
                                {{ $pending->title }}
                            </a>
                            <p class="text-xs text-[#666666] mt-0.5">
                                By <strong>{{ $pending->author->name }}</strong> • {{ $pending->category->name }} • {{ $pending->district ?? 'State' }} • {{ $pending->updated_at->diffForHumans() }}
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <a href="{{ route('panel.articles.preview', $pending) }}" target="_blank" class="px-3 py-1.5 border hairline-border text-xs font-bold text-[#121212] hover:border-[#ce0f2e]">
                                Preview ↗
                            </a>
                            <a href="{{ route('panel.articles.edit', $pending) }}" class="px-3 py-1.5 border hairline-border text-xs font-bold text-slate-700 hover:border-[#121212]">
                                Edit
                            </a>
                            <form action="{{ route('panel.articles.publish', $pending) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700 cursor-pointer">
                                    ✓ Approve &amp; Publish
                                </button>
                            </form>
                            <form action="{{ route('panel.articles.reject', $pending) }}" method="POST" class="flex items-center gap-1">
                                @csrf
                                <input type="text" name="rejection_reason" required placeholder="Revision reason..." class="border border-rose-200 px-2.5 py-1.5 text-xs w-40">
                                <button type="submit" class="px-3 py-1.5 bg-[#ce0f2e] text-white text-xs font-bold hover:bg-[#a50c25] cursor-pointer">
                                    Reject
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Visual Analytics Section (Category Performance + District Coverage) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6">
        <div class="lg:col-span-6 bg-white border hairline-border p-5 shadow-xs">
            <div class="flex items-center justify-between pb-3 mb-4 border-b hairline-border">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-[#ce0f2e]"></span>
                    <h2 class="text-xs font-bold uppercase tracking-widest text-[#121212]">Category Views Analytics</h2>
                </div>
                <span class="text-[11px] text-[#666666]">Top 6 Categories</span>
            </div>
            @php $maxCatViews = max(1, (int) $categoryAnalytics->max('articles_sum_views_count')); @endphp
            <div class="space-y-3.5">
                @foreach($categoryAnalytics as $catStat)
                    @php
                        $views = (int) $catStat->articles_sum_views_count;
                        $pct = round(($views / $maxCatViews) * 100);
                    @endphp
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-bold text-[#121212]">{{ $catStat->name }} <span class="text-[#666666] font-normal">({{ $catStat->articles_count }} stories)</span></span>
                            <span class="font-extrabold text-[#121212]">{{ number_format($views) }} views</span>
                        </div>
                        <div class="w-full h-2.5 bg-slate-100 overflow-hidden">
                            <div class="h-full transition-all" style="width: {{ $pct }}%; background-color: {{ $catStat->color ?? '#ce0f2e' }}"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-6 bg-white border hairline-border p-5 shadow-xs">
            <div class="flex items-center justify-between pb-3 mb-4 border-b hairline-border">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-[#121212]"></span>
                    <h2 class="text-xs font-bold uppercase tracking-widest text-[#121212]">District-Wise Reach Analytics</h2>
                </div>
                <span class="text-[11px] text-[#666666]">Top 6 Districts</span>
            </div>
            @php $maxDistViews = max(1, (int) $districtAnalytics->max('total_views')); @endphp
            <div class="space-y-3.5">
                @foreach($districtAnalytics as $distStat)
                    @php
                        $dViews = (int) $distStat->total_views;
                        $dPct = round(($dViews / $maxDistViews) * 100);
                    @endphp
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-bold text-[#121212]">{{ $distStat->district }} <span class="text-[#666666] font-normal">({{ $distStat->total_stories }} stories)</span></span>
                            <span class="font-extrabold text-[#ce0f2e]">{{ number_format($dViews) }} views</span>
                        </div>
                        <div class="w-full h-2.5 bg-slate-100 overflow-hidden">
                            <div class="h-full bg-[#121212]" style="width: {{ $dPct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Bottom Grid: Recent Articles + Trending + Top Authors -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 bg-white border hairline-border shadow-xs">
            <div class="px-5 py-4 border-b hairline-border flex items-center justify-between">
                <h2 class="font-editorial text-lg font-bold text-[#121212]">Recent News Activity</h2>
                <a href="{{ route('panel.articles.index') }}" class="text-xs font-bold text-[#ce0f2e] hover:underline">View All →</a>
            </div>
            <div class="divide-y hairline-border">
                @forelse($recentArticles as $article)
                    <div class="px-5 py-3.5 flex items-center justify-between gap-4 hover:bg-slate-50">
                        <div class="min-w-0">
                            <a href="{{ route('panel.articles.edit', $article) }}" class="text-sm font-bold text-[#121212] hover:text-[#ce0f2e] truncate block">
                                {{ $article->title }}
                            </a>
                            <p class="text-xs text-[#666666] mt-0.5">
                                {{ $article->category->name }} • By {{ $article->author->name }} • {{ number_format($article->views_count) }} readers • {{ $article->avg_read_minutes }} min avg
                            </p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <a href="{{ route('panel.articles.preview', $article) }}" target="_blank" class="text-[11px] font-bold text-[#ce0f2e] hover:underline">Preview ↗</a>
                            <span class="text-[11px] font-bold px-2.5 py-1 border {{ $article->status->badgeClass() }}">
                                {{ $article->status->label() }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-sm text-slate-500">No articles yet. Start writing your first story!</div>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white border hairline-border shadow-xs">
                <div class="px-5 py-3.5 border-b hairline-border flex items-center justify-between">
                    <h2 class="text-xs font-bold uppercase tracking-widest text-[#121212]">Top Trending News</h2>
                    <span class="text-[10px] font-bold text-[#ce0f2e] uppercase">Most Read</span>
                </div>
                <div class="divide-y hairline-border">
                    @foreach($trendingArticles as $idx => $trend)
                        <div class="px-5 py-3 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="font-editorial text-lg font-bold text-[#ce0f2e]">{{ $idx + 1 }}</span>
                                <a href="{{ route('portal.article', $trend->slug) }}" target="_blank" class="text-xs font-bold text-[#121212] hover:text-[#ce0f2e] line-clamp-1">
                                    {{ $trend->title }}
                                </a>
                            </div>
                            <span class="shrink-0 text-xs font-extrabold text-slate-700">{{ number_format($trend->views_count) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            @if($user->isAdmin() && ! empty($extra['top_authors']))
                <div class="bg-white border hairline-border shadow-xs">
                    <div class="px-5 py-3.5 border-b hairline-border flex items-center justify-between">
                        <h2 class="text-xs font-bold uppercase tracking-widest text-[#121212]">Top Performing Authors</h2>
                        <a href="{{ route('panel.users.index') }}" class="text-xs font-bold text-[#ce0f2e] hover:underline">All Staff →</a>
                    </div>
                    <div class="divide-y hairline-border">
                        @foreach($extra['top_authors'] as $topAuthor)
                            <div class="px-5 py-3 flex items-center justify-between">
                                <div class="flex items-center gap-2.5">
                                    <img src="{{ $topAuthor->avatar_url }}" alt="{{ $topAuthor->name }}" class="w-8 h-8 rounded-full object-cover">
                                    <div>
                                        <p class="text-xs font-bold text-[#121212]">{{ $topAuthor->name }}</p>
                                        <p class="text-[11px] text-[#666666]">{{ $topAuthor->articles_count }} stories • {{ $topAuthor->district }}</p>
                                    </div>
                                </div>
                                <span class="text-xs font-extrabold text-emerald-700">{{ number_format((int) $topAuthor->articles_sum_views_count) }} views</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
