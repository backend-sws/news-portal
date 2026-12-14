@extends('layouts.portal')

@php $brandFull = trim(($siteSettings['brand_name_primary'] ?? 'BHARAT').' '.($siteSettings['brand_name_accent'] ?? 'LIVE')); @endphp
@section('title', 'खबरें खोजें — ' . $brandFull)

@section('content')
    <div class="max-w-[1600px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="border hairline-border bg-[#f7f7f7] dark:bg-[#191919] p-6 mb-8">
            <div class="flex items-center gap-2.5 mb-4">
                <span class="w-2.5 h-2.5 bg-[#ce0f2e]"></span>
                <h1 class="font-editorial text-2xl sm:text-3xl font-bold">खबरें और वीडियो खोजें</h1>
            </div>
            <form action="{{ route('portal.search') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3">
                <input type="text" name="q" value="{{ $query }}" placeholder="कीवर्ड, नेता, योजना या घटना का नाम लिखें..."
                       class="md:col-span-7 border hairline-border bg-white dark:bg-[#121212] px-4 py-3 text-sm focus:border-[#ce0f2e] focus:outline-none">
                <select name="district" class="md:col-span-3 border hairline-border bg-white dark:bg-[#121212] px-4 py-3 text-sm focus:border-[#ce0f2e] focus:outline-none">
                    <x-district-options :selected="$district" placeholder="सभी ज़िले" />
                </select>
                <button type="submit" class="md:col-span-2 bg-[#ce0f2e] hover:bg-[#a50c25] px-5 py-3 text-xs font-bold uppercase tracking-wider text-white transition cursor-pointer">
                    फ़िल्टर करें
                </button>
            </form>
        </div>

        <x-ad-slot :ad="$portalAds['search_top_banner'] ?? null" size="leaderboard" hint="970×120 Search Page Banner" class="my-8" />

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-8">
            @forelse($articles as $article)
                <article class="group flex flex-col border-b hairline-border pb-4">
                    <a href="{{ route('portal.article', $article->slug) }}" class="block aspect-video overflow-hidden bg-slate-100 mb-3">
                        <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
                    </a>
                    <div class="flex items-center justify-between text-xs mb-1.5">
                        <div class="flex items-center gap-2 text-[#666666] dark:text-slate-400">
                            <span class="font-semibold text-[#ce0f2e]">{{ $article->category->name }}</span>
                            <span>|</span>
                            <span>{{ $article->district ?? $article->published_at?->diffForHumans() }}</span>
                        </div>
                        <x-share-menu :url="route('portal.article', $article->slug)" :title="$article->title" />
                    </div>
                    <a href="{{ route('portal.article', $article->slug) }}">
                        <h2 class="text-lg font-semibold leading-snug group-hover:text-[#ce0f2e] line-clamp-2 transition">{{ $article->title }}</h2>
                    </a>
                </article>
            @empty
                <div class="col-span-full border hairline-border p-12 text-center text-slate-500">
                    कोई खबर नहीं मिली। कृपया दूसरा कीवर्ड या ज़िला चुनें।
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $articles->links() }}
        </div>
    </div>
@endsection
