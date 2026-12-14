@extends('layouts.portal')

@php $brandFull = trim(($siteSettings['brand_name_primary'] ?? 'BHARAT').' '.($siteSettings['brand_name_accent'] ?? 'LIVE')); @endphp
@section('title', $category->name . ' — ' . $brandFull)

@section('content')
    <div class="max-w-[1600px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Category Header -->
        <div class="flex flex-wrap items-center justify-between gap-4 border-b-2 pb-4 mb-6" style="border-color: {{ $category->color }}">
            <div>
                <div class="flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 bg-[#ce0f2e]"></span>
                    <h1 class="font-editorial text-3xl sm:text-4xl font-bold">{{ $category->name }}</h1>
                </div>
                @if($category->description)
                    <p class="text-sm text-[#666666] dark:text-slate-400 mt-1">{{ $category->description }}</p>
                @endif
            </div>
            <span class="text-xs font-bold px-3 py-1.5 bg-[#121212] text-white uppercase tracking-wider">
                {{ $articles->total() + ($bannerArticle ? 1 : 0) }} खबरें
            </span>
        </div>

        <x-ad-slot :ad="$portalAds['category_top_banner'] ?? null" size="leaderboard" hint="970×120 Category Banner" class="mb-8" />

        <!-- Top Hero Section: Category Lead Banner (Left) + Non-Header Categories (Right) -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-10 pb-8 border-b hairline-border">
            <!-- Left 8 cols: Category Featured News Banner -->
            <div class="lg:col-span-8">
                @if($bannerArticle)
                    <article class="relative h-full min-h-[380px] sm:min-h-[440px] bg-[#121212] text-white overflow-hidden group border hairline-border">
                        <a href="{{ route('portal.article', $bannerArticle->slug) }}" class="block w-full h-full">
                            <img src="{{ $bannerArticle->image_url }}" alt="{{ $bannerArticle->title }}"
                                 class="w-full h-full min-h-[380px] sm:min-h-[440px] object-cover group-hover:scale-[1.03] transition-transform duration-500">
                            <div class="absolute inset-0 bg-linear-to-t from-black/95 via-black/45 to-black/15"></div>
                        </a>

                        <div class="absolute top-4 left-4 flex items-center gap-2 z-10">
                            <span class="bg-[#ce0f2e] text-white px-3 py-1 text-xs font-bold uppercase tracking-wider">
                                {{ $category->name }} • प्रमुख खबर
                            </span>
                            @if($bannerArticle->district)
                                <span class="bg-white text-[#121212] px-2.5 py-1 text-xs font-bold">
                                    {{ $bannerArticle->district }}
                                </span>
                            @endif
                        </div>

                        <div class="absolute bottom-0 inset-x-0 p-5 sm:p-8 z-10">
                            <a href="{{ route('portal.article', $bannerArticle->slug) }}">
                                <h2 class="font-editorial text-2xl sm:text-3xl lg:text-[34px] font-bold leading-snug text-white hover:text-amber-200 transition">
                                    {{ $bannerArticle->title }}
                                </h2>
                            </a>
                            @if($bannerArticle->excerpt)
                                <p class="mt-2.5 text-sm text-white/80 line-clamp-2 max-w-3xl">
                                    {{ $bannerArticle->excerpt }}
                                </p>
                            @endif
                            <div class="mt-4 flex flex-wrap items-center justify-between gap-3 text-xs text-white/75 pt-3 border-t border-white/15">
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold text-white">{{ $bannerArticle->author->name }}</span>
                                    <span>|</span>
                                    <span>{{ $bannerArticle->published_at?->diffForHumans() }}</span>
                                    <span>|</span>
                                    <span>{{ number_format($bannerArticle->views_count) }} views</span>
                                </div>
                                <x-share-menu :url="route('portal.article', $bannerArticle->slug)" :title="$bannerArticle->title" :compact="false" />
                            </div>
                        </div>
                    </article>
                @else
                    <div class="border hairline-border p-12 text-center text-slate-500">
                        इस श्रेणी में अभी कोई प्रमुख खबर उपलब्ध नहीं है।
                    </div>
                @endif
            </div>

            <!-- Right 4 cols: Other Categories (Not in Header Nav) -->
            <aside class="lg:col-span-4 border hairline-border bg-[#f7f7f7] dark:bg-[#191919] p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-3 mb-4 border-b hairline-border">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 bg-[#ce0f2e]"></span>
                            <h2 class="text-xs font-bold uppercase tracking-widest">अन्य श्रेणियाँ • MORE TOPICS</h2>
                        </div>
                        <span class="text-[11px] font-semibold text-[#666666] dark:text-slate-400">Explore</span>
                    </div>

                    <div class="divide-y hairline-border">
                        @foreach($otherCategories as $otherCat)
                            <a href="{{ route('portal.category', $otherCat->slug) }}"
                               class="py-3 first:pt-0 flex items-center justify-between group hover:pl-1 transition-all">
                                <div class="flex items-center gap-3">
                                    <span class="w-2.5 h-6 shrink-0" style="background-color: {{ $otherCat->color }}"></span>
                                    <div>
                                        <p class="text-sm font-bold group-hover:text-[#ce0f2e] transition">{{ $otherCat->name }}</p>
                                        <p class="text-[11px] text-[#666666] dark:text-slate-400">{{ $otherCat->name_en }}</p>
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 text-[11px] font-bold border hairline-border bg-white dark:bg-[#121212] group-hover:border-[#ce0f2e] group-hover:text-[#ce0f2e] transition">
                                    {{ $otherCat->published_articles_count }} खबरें →
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="mt-5 pt-4 border-t hairline-border">
                    <a href="{{ route('portal.search') }}" class="block w-full text-center py-2.5 bg-[#121212] hover:bg-[#ce0f2e] text-white text-xs font-bold uppercase tracking-wider transition">
                        सभी ज़िले व खबरें देखें →
                    </a>
                </div>
            </aside>
        </section>

        <!-- Below Banner: Category News Grid + Trending Sidebar -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-9">
                <div class="flex items-center gap-2.5 mb-5">
                    <span class="w-2.5 h-2.5 bg-[#ce0f2e]"></span>
                    <h2 class="font-editorial text-2xl font-bold">{{ $category->name }} की अन्य खबरें</h2>
                </div>

                @if($articles->isEmpty())
                    <div class="border hairline-border p-10 text-center text-sm text-slate-500">
                        इस श्रेणी की सभी उपलब्ध खबरें ऊपर प्रमुख बैनर में दिखाई गई हैं।
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-8">
                        @foreach($articles as $article)
                            <article class="group flex flex-col border-b hairline-border pb-4">
                                <a href="{{ route('portal.article', $article->slug) }}" class="block aspect-video overflow-hidden bg-slate-100 mb-3">
                                    <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
                                </a>
                                <div class="flex items-center justify-between text-xs mb-1.5">
                                    <div class="flex items-center gap-2 text-[#666666] dark:text-slate-400">
                                        <span class="font-semibold text-[#ce0f2e]">{{ $article->district ?? $category->name }}</span>
                                        <span>|</span>
                                        <span>{{ $article->published_at?->diffForHumans() }}</span>
                                    </div>
                                    <x-share-menu :url="route('portal.article', $article->slug)" :title="$article->title" />
                                </div>
                                <a href="{{ route('portal.article', $article->slug) }}">
                                    <h3 class="text-lg font-semibold leading-snug group-hover:text-[#ce0f2e] transition line-clamp-2">
                                        {{ $article->title }}
                                    </h3>
                                </a>
                                <p class="mt-2 text-xs text-[#666666] dark:text-slate-400 line-clamp-2">{{ $article->excerpt }}</p>
                            </article>
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $articles->links() }}
                    </div>
                @endif
            </div>

            <aside class="lg:col-span-3 space-y-6">
                <div class="border hairline-border p-5 bg-[#f7f7f7] dark:bg-[#191919]">
                    <div class="flex items-center gap-2 pb-3 mb-4 border-b hairline-border">
                        <span class="w-2 h-2 bg-[#ce0f2e]"></span>
                        <h2 class="text-xs font-bold uppercase tracking-widest">ट्रेंडिंग खबरें • TRENDING</h2>
                    </div>
                    <div class="divide-y hairline-border">
                        @foreach($trending as $trend)
                            <div class="py-3 first:pt-0 last:pb-0 group">
                                <a href="{{ route('portal.article', $trend->slug) }}" class="text-sm font-semibold group-hover:text-[#ce0f2e] leading-snug block">{{ $trend->title }}</a>
                                <div class="mt-1 flex items-center justify-between text-[11px] text-[#666666] dark:text-slate-400">
                                    <span>{{ $trend->category->name }}</span>
                                    <x-share-menu :url="route('portal.article', $trend->slug)" :title="$trend->title" />
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <x-ad-slot :ad="$portalAds['sidebar_top'] ?? $sidebarAd ?? null" size="sidebar" hint="300×250 Sidebar Top" />
                <x-ad-slot :ad="$portalAds['sidebar_bottom'] ?? null" size="tall_sidebar" hint="300×360 Sidebar Tall" />
            </aside>
        </div>
    </div>
@endsection
