@extends('layouts.panel')

@section('heading', $pageTitle ?? (auth()->user()->canPublishDirectly() ? 'All News Articles' : 'My News Articles'))

@section('content')
    <x-panel-kpi-grid :cards="[
        ['label' => 'Total Articles', 'value' => $kpis['total'], 'hint' => 'All matched scope', 'border' => 'border-t-[#121212]'],
        ['label' => 'Published Live', 'value' => $kpis['published'], 'hint' => 'Visible on portal', 'border' => 'border-t-emerald-600', 'labelColor' => 'text-emerald-700', 'valueColor' => 'text-emerald-700'],
        ['label' => 'Pending Approval', 'value' => $kpis['pending'], 'hint' => 'Awaiting review', 'border' => 'border-t-amber-500', 'labelColor' => 'text-amber-700', 'valueColor' => 'text-amber-700'],
        ['label' => 'Total Readers', 'value' => $kpis['views'], 'hint' => 'Cumulative reads', 'border' => 'border-t-[#ce0f2e]', 'labelColor' => 'text-[#ce0f2e]', 'valueColor' => 'text-[#ce0f2e]'],
    ]" />

    <div class="bg-white border hairline-border p-4 mb-6 shadow-xs">
        <form action="{{ url()->current() }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-center">
            <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search headline, excerpt, district..."
                   class="lg:col-span-3 border hairline-border bg-[#f7f7f7] px-3.5 py-2 text-sm focus:border-[#ce0f2e] focus:bg-white focus:outline-none">

            <select name="category" class="lg:col-span-2 border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->slug }}" @selected(($filters['category'] ?? '') === $cat->slug)>{{ $cat->name }}</option>
                @endforeach
            </select>

            <select name="district" class="lg:col-span-2 border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                <x-district-options :selected="$filters['district'] ?? ''" placeholder="All Districts" />
            </select>

            @if($authors->isNotEmpty())
                <select name="author_id" class="lg:col-span-2 border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    <option value="">All Authors</option>
                    @foreach($authors as $authUser)
                        <option value="{{ $authUser->id }}" @selected((string) ($filters['author_id'] ?? '') === (string) $authUser->id)>{{ $authUser->name }}</option>
                    @endforeach
                </select>
            @endif

            <select name="status" class="lg:col-span-2 border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                <option value="">All Statuses</option>
                @foreach($statuses as $status)
                    <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>

            <div class="lg:col-span-1 flex items-center gap-2">
                <button type="submit" class="w-full py-2 bg-[#121212] hover:bg-[#ce0f2e] text-white text-xs font-bold uppercase tracking-wider transition cursor-pointer">
                    Filter
                </button>
                @if(array_filter($filters ?? []))
                    <a href="{{ url()->current() }}" title="Clear Filters" class="px-2.5 py-2 border hairline-border text-xs font-bold hover:border-[#ce0f2e]">✕</a>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white border hairline-border shadow-xs overflow-x-auto">
        <div class="px-5 py-3 border-b hairline-border flex items-center justify-between text-xs text-[#666666]">
            <span>Showing <strong>{{ $articles->firstItem() ?? 0 }}</strong> to <strong>{{ $articles->lastItem() ?? 0 }}</strong> of <strong>{{ $articles->total() }}</strong> stories</span>
            <a href="{{ route('panel.articles.create') }}" class="font-bold text-[#ce0f2e] hover:underline">+ Write News Story</a>
        </div>

        <table class="w-full text-left text-sm">
            <thead class="bg-[#f7f7f7] border-b hairline-border text-[11px] uppercase tracking-wider text-[#666666]">
                <tr>
                    <th class="px-4 py-3">Headline &amp; Flags</th>
                    <th class="px-4 py-3">Category</th>
                    <th class="px-4 py-3">Author</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Readers &amp; Read Time</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y hairline-border">
                @forelse($articles as $article)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 max-w-md">
                            <p class="font-bold text-[#121212] line-clamp-1">{{ $article->title }}</p>
                            <div class="flex flex-wrap items-center gap-1.5 mt-1 text-[10px] text-[#666666]">
                                @if($article->district) <span class="px-1.5 py-0.5 bg-slate-100">{{ $article->district }}</span> @endif
                                @if($article->is_lead) <span class="px-1.5 py-0.5 bg-purple-100 text-purple-800 font-bold">LEAD</span> @endif
                                @if($article->is_breaking) <span class="px-1.5 py-0.5 bg-red-100 text-[#ce0f2e] font-bold">BREAKING</span> @endif
                                @if($article->video_url) <span class="px-1.5 py-0.5 bg-slate-900 text-white font-bold">VIDEO</span> @endif
                                @if($article->audio_url) <span class="px-1.5 py-0.5 bg-amber-100 text-amber-800 font-bold">AUDIO</span> @endif
                            </div>
                        </td>
                        <td class="px-4 py-3 text-xs font-semibold">{{ $article->category->name }}</td>
                        <td class="px-4 py-3 text-xs text-[#666666]">{{ $article->author->name }}</td>
                        <td class="px-4 py-3">
                            <span class="text-[11px] font-bold px-2.5 py-1 border {{ $article->status->badgeClass() }}">
                                {{ $article->status->label() }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <p class="font-bold text-[#121212]">{{ number_format($article->views_count) }} readers</p>
                            <p class="text-[#666666]">{{ $article->avg_read_minutes }} min avg • {{ number_format($article->total_read_minutes) }}m total</p>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('panel.articles.preview', $article) }}" target="_blank" class="text-xs font-bold text-[#121212] hover:text-[#ce0f2e]">Preview ↗</a>
                            <a href="{{ route('panel.articles.edit', $article) }}" class="text-xs font-bold text-indigo-700 hover:underline">Edit</a>

                            @if(auth()->user()->canPublishDirectly() && ! $article->isPublished())
                                <form action="{{ route('panel.articles.publish', $article) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-xs font-bold text-emerald-700 hover:underline cursor-pointer">Approve</button>
                                </form>
                            @endif

                            @if($article->canBeDeletedBy(auth()->user()))
                                <form action="{{ route('panel.articles.destroy', $article) }}" method="POST" class="inline" onsubmit="return confirm('Delete this article?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-bold text-[#ce0f2e] hover:underline cursor-pointer">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-slate-500">No articles match your current filters.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">
        {{ $articles->links() }}
    </div>
@endsection
