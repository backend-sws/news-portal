@extends('layouts.portal')

@php $brandFull = trim(($siteSettings['brand_name_primary'] ?? 'BHARAT').' '.($siteSettings['brand_name_accent'] ?? 'LIVE')); @endphp
@section('title', $author->name . ' — ' . $brandFull . ' Reporter')

@section('content')
    <div class="max-w-[1600px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="border hairline-border bg-[#f7f7f7] dark:bg-[#191919] p-6 mb-8 flex flex-col sm:flex-row items-center gap-6">
            <img src="{{ $author->avatar_url }}" alt="{{ $author->name }}" class="w-20 h-20 rounded-full object-cover border-2 border-[#ce0f2e]">
            <div>
                <h1 class="font-editorial text-2xl sm:text-3xl font-bold">{{ $author->name }}</h1>
                <p class="text-sm font-semibold text-[#ce0f2e] mt-0.5">
                    {{ $author->designation ?? $author->role->label() }}
                    @if($author->district) • {{ $author->district }} @endif
                </p>
                @if($author->bio)
                    <p class="mt-2 text-sm text-[#666666] dark:text-slate-400 max-w-2xl">{{ $author->bio }}</p>
                @endif
            </div>
        </div>

        <x-ad-slot :ad="$portalAds['search_top_banner'] ?? null" size="leaderboard" hint="970×120 Author Page Banner" class="my-8" />

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-8">
            @foreach($articles as $article)
                <article class="group flex flex-col border-b hairline-border pb-4">
                    <a href="{{ route('portal.article', $article->slug) }}" class="block aspect-video overflow-hidden bg-slate-100 mb-3">
                        <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
                    </a>
                    <div class="flex items-center justify-between text-xs mb-1.5">
                        <span class="font-semibold text-[#ce0f2e]">{{ $article->category->name }}</span>
                        <x-share-menu :url="route('portal.article', $article->slug)" :title="$article->title" />
                    </div>
                    <a href="{{ route('portal.article', $article->slug) }}">
                        <h2 class="text-lg font-semibold leading-snug group-hover:text-[#ce0f2e] line-clamp-2">{{ $article->title }}</h2>
                    </a>
                    <p class="mt-2 text-[11px] text-[#666666] dark:text-slate-400">{{ $article->published_at?->diffForHumans() }}</p>
                </article>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $articles->links() }}
        </div>
    </div>
@endsection
