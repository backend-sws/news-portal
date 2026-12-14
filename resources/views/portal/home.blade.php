@extends('layouts.portal')

@section('content')
    <!-- 1. Full-Bleed Hero Slider (News5 Demo-Seven Style) -->
    @if($heroSlides->isNotEmpty())
        <section class="relative w-full bg-[#121212] text-white overflow-hidden">
            <div id="hero-slider" class="relative min-h-[430px] sm:min-h-[500px] lg:min-h-[560px]">
                @foreach($heroSlides as $idx => $slide)
                    <div data-hero-slide="{{ $idx }}"
                         class="{{ $idx === 0 ? 'opacity-100 z-10' : 'opacity-0 pointer-events-none z-0' }} absolute inset-0 transition-opacity duration-500">
                        <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-linear-to-t from-black/90 via-black/45 to-black/20"></div>

                        <div class="absolute inset-0 max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col justify-end pb-10 sm:pb-14">
                            <div class="max-w-3xl">
                                <div class="flex items-center gap-2 mb-3">
                                    <a href="{{ route('portal.category', $slide->category->slug) }}"
                                       class="bg-white text-[#ce0f2e] px-2.5 py-1 text-xs font-bold rounded-[4px] shadow-xs">
                                        {{ $slide->category->name }}
                                    </a>
                                    @if($slide->is_breaking)
                                        <span class="bg-[#ce0f2e] text-white px-2.5 py-1 text-xs font-bold uppercase tracking-wider rounded-[4px]">
                                            Breaking
                                        </span>
                                    @endif
                                </div>

                                <a href="{{ route('portal.article', $slide->slug) }}" class="group">
                                    <h1 class="font-editorial text-2xl sm:text-4xl lg:text-[42px] font-bold leading-[1.18] tracking-tight text-white group-hover:text-amber-200 transition">
                                        {{ $slide->title }}
                                    </h1>
                                </a>

                                <div class="mt-4 flex flex-wrap items-center gap-4 text-xs text-white/80">
                                    <span>By <strong class="text-white">{{ $slide->author->name }}</strong></span>
                                    <span>|</span>
                                    <span>{{ $slide->published_at?->diffForHumans() }}</span>
                                    @if($slide->district)
                                        <span>|</span>
                                        <span>{{ $slide->district }}</span>
                                    @endif
                                    <span>|</span>
                                    <button type="button" onclick="copyNewsLink('{{ route('portal.article', $slide->slug) }}', this, event)"
                                            class="inline-flex items-center gap-1 text-white/90 hover:text-amber-300 font-semibold cursor-pointer">
                                        <span>⧉</span> <span>Copy Link</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <!-- Prev / Next Circular Arrows -->
                <div class="hidden sm:flex items-center gap-2 absolute top-6 right-6 z-20">
                    <button type="button" onclick="stepHeroSlide(-1)" aria-label="Previous"
                            class="w-11 h-11 rounded-full bg-black/50 hover:bg-[#ce0f2e] border border-white/25 text-white flex items-center justify-center transition cursor-pointer">‹</button>
                    <button type="button" onclick="stepHeroSlide(1)" aria-label="Next"
                            class="w-11 h-11 rounded-full bg-black/50 hover:bg-[#ce0f2e] border border-white/25 text-white flex items-center justify-center transition cursor-pointer">›</button>
                </div>

                <!-- Bottom-Right Vertical Auto-Scrolling Headline Switcher -->
                <div class="hidden xl:flex flex-col absolute right-8 bottom-8 z-20 w-96 bg-black/80 backdrop-blur-xs border border-white/15">
                    <div class="px-4 py-2 border-b border-white/15 flex items-center justify-between text-[10px] font-bold uppercase tracking-widest text-amber-400">
                        <span class="flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#ce0f2e] animate-ping"></span>
                            LIVE HEADLINES
                        </span>
                        <!-- <span class="text-white/50">Hover to pause</span> -->
                    </div>
                    <div class="h-[296px] overflow-hidden relative">
                        <div class="{{ $heroSlides->count() > 1 ? 'animate-hero-vertical' : 'flex flex-col' }}">
                            @foreach($heroSlides as $idx => $switcher)
                                <button type="button" onclick="setHeroSlide({{ $idx }})"
                                        data-hero-tab="{{ $idx }}"
                                        class="w-full text-left px-4 py-3 border-b border-white/15 transition hover:bg-white/10 cursor-pointer {{ $idx === 0 ? 'border-l-4 border-l-[#ce0f2e] bg-white/10' : '' }}">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-amber-400 block">{{ $switcher->category->name }}</span>
                                    <span class="text-sm font-semibold text-white line-clamp-2 leading-snug">{{ $switcher->title }}</span>
                                </button>
                            @endforeach
                            @if($heroSlides->count() > 1)
                                @foreach($heroSlides as $idx => $switcher)
                                    <button type="button" onclick="setHeroSlide({{ $idx }})"
                                            data-hero-tab="{{ $idx }}"
                                            class="w-full text-left px-4 py-3 border-b border-white/15 transition hover:bg-white/10 cursor-pointer {{ $idx === 0 ? 'border-l-4 border-l-[#ce0f2e] bg-white/10' : '' }}">
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-amber-400 block">{{ $switcher->category->name }}</span>
                                        <span class="text-sm font-semibold text-white line-clamp-2 leading-snug">{{ $switcher->title }}</span>
                                    </button>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Full-Width Container -->
    <div class="max-w-[1600px] w-full mx-auto px-4 sm:px-6 lg:px-8">

        <!-- 2. Ad Slot Banner 1 -->
        <x-ad-slot :ad="$headerAd" size="leaderboard" hint="970×90 Header Banner" class="my-8" />

        <!-- 3. Trending + Live Poll + Bihar/Jharkhand Tabbed News Strip -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 py-6 border-t hairline-border">
            <!-- Left 8 cols: State Tabs (Bihar / Jharkhand) -->
            <div class="lg:col-span-8 min-w-0">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-5 border-b hairline-border">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 bg-[#ce0f2e]"></span>
                        <h2 class="font-editorial text-2xl sm:text-3xl font-bold">बिहार और झारखंड विशेष</h2>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" id="tab-btn-bihar" onclick="switchStateTab('bihar')"
                                class="px-4 py-1.5 text-xs font-bold uppercase tracking-wider bg-[#ce0f2e] text-white cursor-pointer transition">
                            बिहार न्यूज़
                        </button>
                        <button type="button" id="tab-btn-jharkhand" onclick="switchStateTab('jharkhand')"
                                class="px-4 py-1.5 text-xs font-bold uppercase tracking-wider border hairline-border hover:border-[#ce0f2e] cursor-pointer transition">
                            झारखंड न्यूज़
                        </button>
                    </div>
                </div>

                <div id="state-tab-bihar" class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    @foreach($biharArticles as $item)
                        <article class="group border-b hairline-border pb-4 flex flex-col">
                            <a href="{{ route('portal.article', $item->slug) }}" class="block aspect-video overflow-hidden bg-slate-100 mb-3">
                                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
                            </a>
                            <div class="flex items-center justify-between text-xs mb-1.5">
                                <div class="flex items-center gap-2 text-[#666666] dark:text-slate-400">
                                    <span class="font-semibold text-[#ce0f2e]">{{ $item->district ?: $item->category->name }}</span>
                                    <span>|</span>
                                    <span>{{ $item->published_at?->diffForHumans() }}</span>
                                </div>
                                <x-share-menu :url="route('portal.article', $item->slug)" :title="$item->title" />
                            </div>
                            <a href="{{ route('portal.article', $item->slug) }}">
                                <h3 class="text-lg font-semibold leading-snug group-hover:text-[#ce0f2e] transition line-clamp-2">{{ $item->title }}</h3>
                            </a>
                        </article>
                    @endforeach
                </div>

                <div id="state-tab-jharkhand" class="hidden grid-cols-1 sm:grid-cols-2 gap-6">
                    @foreach($jharkhandArticles as $item)
                        <article class="group border-b hairline-border pb-4 flex flex-col">
                            <a href="{{ route('portal.article', $item->slug) }}" class="block aspect-video overflow-hidden bg-slate-100 mb-3">
                                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
                            </a>
                            <div class="flex items-center justify-between text-xs mb-1.5">
                                <div class="flex items-center gap-2 text-[#666666] dark:text-slate-400">
                                    <span class="font-semibold text-emerald-600">{{ $item->district ?: $item->category->name }}</span>
                                    <span>|</span>
                                    <span>{{ $item->published_at?->diffForHumans() }}</span>
                                </div>
                                <x-share-menu :url="route('portal.article', $item->slug)" :title="$item->title" />
                            </div>
                            <a href="{{ route('portal.article', $item->slug) }}">
                                <h3 class="text-lg font-semibold leading-snug group-hover:text-[#ce0f2e] transition line-clamp-2">{{ $item->title }}</h3>
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>

            <!-- Right 4 cols: Trending Now + Live Poll -->
            <aside class="lg:col-span-4 space-y-6 min-w-0">
                <div class="border hairline-border p-5 bg-[#f7f7f7] dark:bg-[#191919]">
                    <div class="flex items-center justify-between pb-3 mb-4 border-b hairline-border">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 bg-[#ce0f2e]"></span>
                            <h2 class="text-xs font-bold uppercase tracking-widest">सबसे ज़्यादा पढ़ी गई • TRENDING</h2>
                        </div>
                    </div>
                    <ol class="divide-y hairline-border">
                        @foreach($trendingStories as $index => $trend)
                            <li class="py-3 first:pt-0 last:pb-0 flex items-start gap-3 group">
                                <span class="font-editorial text-2xl font-bold text-[#ce0f2e]/80 leading-none w-6 shrink-0">{{ $index + 1 }}</span>
                                <div class="min-w-0 flex-1">
                                    <a href="{{ route('portal.article', $trend->slug) }}" class="text-sm font-semibold leading-snug group-hover:text-[#ce0f2e] transition line-clamp-2 block">
                                        {{ $trend->title }}
                                    </a>
                                    <div class="mt-1 flex items-center justify-between text-[11px] text-[#666666] dark:text-slate-400">
                                        <span>{{ number_format($trend->views_count) }} views</span>
                                        <x-share-menu :url="route('portal.article', $trend->slug)" :title="$trend->title" />
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>

                @if($activePoll)
                    @php
                        $totalVotes = max(1, $activePoll->totalVotes());
                        $votedOptionId = session("voted_poll_{$activePoll->id}");
                    @endphp
                    <div id="poll-widget" class="bg-[#121212] text-white p-5 border-t-4 border-[#ce0f2e]">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold uppercase tracking-widest text-amber-400">आज का सवाल • POLL</span>
                            <span id="poll-total-votes" class="text-[11px] text-white/60 {{ $votedOptionId ? '' : 'hidden' }}">{{ number_format($activePoll->totalVotes()) }} वोट</span>
                        </div>
                        <p class="text-base font-bold leading-snug mb-1.5">{{ $activePoll->question }}</p>
                        <p id="poll-hint" class="text-[11px] mb-4 {{ $votedOptionId ? 'text-emerald-400 font-semibold' : 'text-white/60' }}">
                            {{ $votedOptionId ? '✓ आपका वोट दर्ज हो चुका है।' : 'वोट देने के लिए किसी एक विकल्प पर क्लिक करें:' }}
                        </p>

                        <div id="poll-options-list" class="space-y-2.5">
                            @foreach($activePoll->options as $opt)
                                @php
                                    $pct = (int) round(($opt->votes_count / $totalVotes) * 100);
                                    $isChosen = (int) $votedOptionId === (int) $opt->id;
                                @endphp
                                <button type="button"
                                        data-poll-option="{{ $opt->id }}"
                                        data-vote-url="{{ route('portal.poll.vote', $opt) }}"
                                        onclick="castPollVote(this)"
                                        class="w-full text-left border px-3 py-2.5 text-xs transition cursor-pointer {{ $isChosen ? 'border-amber-400 bg-white/15' : 'border-white/15 bg-white/5 hover:bg-white/10 hover:border-amber-300/60' }}">
                                    <div class="flex items-center justify-between font-semibold gap-2 {{ $votedOptionId ? 'mb-1.5' : '' }}" data-option-row>
                                        <span class="flex items-center gap-2">
                                            <span data-check class="{{ $isChosen ? 'text-emerald-400' : 'text-white/40' }}">{{ $isChosen ? '✓' : '○' }}</span>
                                            <span>{{ $opt->label }}</span>
                                        </span>
                                        <span data-pct class="text-amber-300 font-bold shrink-0 {{ $votedOptionId ? '' : 'hidden' }}">{{ $votedOptionId ? $pct.'%' : '' }}</span>
                                    </div>
                                    <div data-bar-wrap class="w-full bg-white/10 h-1.5 overflow-hidden {{ $votedOptionId ? '' : 'hidden' }}">
                                        <div data-bar class="bg-[#ce0f2e] h-full transition-all duration-500" style="width: {{ $votedOptionId ? $pct : 0 }}%"></div>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <x-ad-slot :ad="$portalAds['sidebar_top'] ?? $sidebarAd ?? null" size="sidebar" hint="300×250 Sidebar Top" />
                <x-ad-slot :ad="$portalAds['sidebar_bottom'] ?? null" size="tall_sidebar" hint="300×360 Sidebar Tall" />
            </aside>
        </section>
    </div>

    <!-- 4. Full-Bleed Dark #191919 "Watch Now" Dual-Channel YouTube Carousel (Moved Up!) -->
    @php
        $carouselVideos = ! empty($youtubeVideos)
            ? $youtubeVideos
            : $videoStories->map(function ($v): array {
                $embed = $v->embed_video_url ?? '';
                preg_match('#embed/([A-Za-z0-9_-]{6,})#', (string) $embed, $m);
                $vidId = $m[1] ?? '';
                $ytThumb = $vidId !== '' ? "https://i.ytimg.com/vi/{$vidId}/hqdefault.jpg" : $v->image_url;

                return [
                    'video_id' => $vidId,
                    'title' => $v->title,
                    'channel_name' => 'Bharat Live',
                    'channel_slot' => 1,
                    'thumbnail' => $ytThumb,
                    'watch_url' => $vidId !== '' ? "https://www.youtube.com/watch?v={$vidId}" : route('portal.article', $v->slug).'#video-player',
                    'embed_url' => $embed,
                    'published_human' => $v->published_at?->diffForHumans() ?? 'Latest',
                ];
            })->values()->all();

        $ch1Label = collect($carouselVideos)->firstWhere('channel_slot', 1)['channel_name'] ?? 'Channel 1';
        $ch2Label = collect($carouselVideos)->firstWhere('channel_slot', 2)['channel_name'] ?? 'Channel 2';
    @endphp

    @if(count($carouselVideos) > 0)
        <section id="yt-carousel-section" class="bg-[#191919] text-white py-12 my-6">
            <div class="max-w-[1600px] w-full mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-center justify-between gap-4 mb-6 pb-3 border-b border-white/15">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 bg-[#ce0f2e]"></span>
                        <h2 class="font-editorial text-2xl sm:text-3xl font-bold">Watch Now • YouTube Latest Videos</h2>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <div class="flex items-center gap-1.5 mr-2 text-[11px] font-bold">
                            <button type="button" onclick="filterYtChannel('all', this)"
                                    class="yt-filter-btn px-2.5 py-1 border border-[#ce0f2e] bg-[#ce0f2e] text-white cursor-pointer transition">
                                All Channels
                            </button>
                            <button type="button" onclick="filterYtChannel('1', this)"
                                    class="yt-filter-btn px-2.5 py-1 border border-white/20 bg-white/5 text-white/80 hover:border-white cursor-pointer transition">
                                {{ $ch1Label }}
                            </button>
                            <button type="button" onclick="filterYtChannel('2', this)"
                                    class="yt-filter-btn px-2.5 py-1 border border-white/20 bg-white/5 text-white/80 hover:border-white cursor-pointer transition">
                                {{ $ch2Label }}
                            </button>
                        </div>

                        <button type="button" onclick="slideYtCarousel(-1)" aria-label="Previous videos"
                                class="w-9 h-9 border border-white/20 bg-white/5 hover:bg-[#ce0f2e] hover:border-[#ce0f2e] flex items-center justify-center font-bold cursor-pointer transition">
                            ‹
                        </button>
                        <button type="button" onclick="slideYtCarousel(1)" aria-label="Next videos"
                                class="w-9 h-9 border border-white/20 bg-white/5 hover:bg-[#ce0f2e] hover:border-[#ce0f2e] flex items-center justify-center font-bold cursor-pointer transition">
                            ›
                        </button>
                    </div>
                </div>

                <!-- Inline Video Player (opens on click) -->
                <div id="yt-inline-player-wrap" class="hidden mb-6 bg-black border border-white/15">
                    <div class="px-4 py-2.5 border-b border-white/10 flex items-center justify-between gap-3 text-xs">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="w-2 h-2 rounded-full bg-[#ce0f2e] animate-pulse shrink-0"></span>
                            <span id="yt-inline-title" class="font-bold text-white truncate"></span>
                        </div>
                        <button type="button" onclick="closeYtInlinePlayer()" class="px-2.5 py-1 bg-white/10 hover:bg-[#ce0f2e] text-white font-bold cursor-pointer shrink-0">
                            ✕ Close
                        </button>
                    </div>
                    <div class="aspect-video max-h-[460px] w-full bg-black">
                        <iframe id="yt-inline-iframe" src="" title="YouTube Video Player" class="w-full h-full"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen></iframe>
                    </div>
                </div>

                <!-- Auto-Sliding Horizontal Video Track -->
                <div id="yt-video-track" class="w-full max-w-full flex gap-4 sm:gap-5 overflow-x-auto no-scrollbar scroll-smooth snap-x snap-mandatory pb-2">
                    @foreach($carouselVideos as $video)
                        <article data-yt-card data-channel-slot="{{ $video['channel_slot'] }}"
                                 class="w-[82%] sm:w-[46%] lg:w-[23.8%] shrink-0 snap-start group">
                            <button type="button"
                                    onclick='playYtInline(@json($video['embed_url']), @json($video['title']), @json($video['watch_url']))'
                                    class="relative block w-full aspect-video overflow-hidden bg-black mb-3 text-left cursor-pointer border border-white/10">
                                <img src="{{ $video['thumbnail'] }}" alt="{{ $video['title'] }}" loading="lazy"
                                     class="w-full h-full object-cover opacity-90 group-hover:scale-[1.04] transition-transform duration-300">
                                <span class="absolute top-2.5 left-2.5 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ (int) $video['channel_slot'] === 2 ? 'bg-amber-400 text-[#121212]' : 'bg-[#ce0f2e] text-white' }}">
                                    {{ $video['channel_name'] }}
                                </span>
                                <span class="absolute top-2.5 right-2.5 w-9 h-9 rounded-full bg-white text-[#121212] flex items-center justify-center shadow-lg text-xs font-bold group-hover:bg-[#ce0f2e] group-hover:text-white transition">
                                    ▶
                                </span>
                            </button>
                            <div class="flex items-center justify-between text-xs text-white/60 mb-1.5">
                                <span>{{ $video['published_human'] }}</span>
                                <a href="{{ $video['watch_url'] }}" target="_blank" rel="noopener" class="text-amber-400 hover:underline font-semibold">YouTube ↗</a>
                            </div>
                            <button type="button"
                                    onclick='playYtInline(@json($video['embed_url']), @json($video['title']), @json($video['watch_url']))'
                                    class="text-left w-full cursor-pointer">
                                <h3 class="text-base font-semibold leading-snug text-white group-hover:text-amber-300 transition line-clamp-2">
                                    {{ $video['title'] }}
                                </h3>
                            </button>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <div class="max-w-[1600px] w-full mx-auto px-4 sm:px-6 lg:px-8">
        <!-- 5. Demo-Seven 7:5 Asymmetric Category Blocks (Top 3 Categories) -->
        @foreach($categorySections->take(3) as $section)
            @if($section->publishedArticles->isNotEmpty())
                <section class="py-8 border-t hairline-border">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2.5 h-2.5 bg-[#ce0f2e]"></span>
                            <h2 class="font-editorial text-2xl sm:text-3xl font-bold">{{ $section->name }}</h2>
                        </div>
                        <a href="{{ route('portal.category', $section->slug) }}"
                           class="px-4 py-2 border hairline-border text-xs font-bold hover:border-[#ce0f2e] hover:text-[#ce0f2e] transition">
                            सभी {{ $section->name }} खबरें →
                        </a>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                        @php $lead = $section->publishedArticles->first(); @endphp
                        @if($lead)
                            <article class="lg:col-span-7 group flex flex-col">
                                <a href="{{ route('portal.article', $lead->slug) }}" class="block aspect-video overflow-hidden bg-slate-100 mb-4">
                                    <img src="{{ $lead->image_url }}" alt="{{ $lead->title }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
                                </a>
                                <div class="flex items-center justify-between text-xs mb-2">
                                    <div class="flex items-center gap-2 text-[#666666] dark:text-slate-400">
                                        <span class="font-semibold text-[#ce0f2e]">{{ $section->name }}</span>
                                        <span>|</span>
                                        <span>{{ $lead->published_at?->diffForHumans() }}</span>
                                    </div>
                                    <x-share-menu :url="route('portal.article', $lead->slug)" :title="$lead->title" />
                                </div>
                                <a href="{{ route('portal.article', $lead->slug) }}">
                                    <h3 class="font-editorial text-xl sm:text-2xl font-bold leading-snug group-hover:text-[#ce0f2e] transition">
                                        {{ $lead->title }}
                                    </h3>
                                </a>
                                <p class="mt-2.5 text-sm text-[#121212]/65 dark:text-slate-400 line-clamp-2">{{ $lead->excerpt }}</p>
                                <div class="mt-4 flex items-center gap-2.5 text-xs font-medium text-[#666666] dark:text-slate-400">
                                    <img src="{{ $lead->author->avatar_url }}" alt="{{ $lead->author->name }}" class="w-6 h-6 rounded-full object-cover">
                                    <span>{{ $lead->author->name }}</span>
                                </div>
                            </article>
                        @endif

                        <div class="lg:col-span-5 divide-y hairline-border">
                            @foreach($section->publishedArticles->skip(1)->take(5) as $item)
                                <article class="py-3.5 first:pt-0 last:pb-0 flex gap-4 group">
                                    <a href="{{ route('portal.article', $item->slug) }}" class="shrink-0 w-36 sm:w-40 aspect-video overflow-hidden bg-slate-100">
                                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
                                    </a>
                                    <div class="min-w-0 flex-1 flex flex-col justify-between">
                                        <a href="{{ route('portal.article', $item->slug) }}">
                                            <h4 class="text-base font-semibold leading-snug line-clamp-2 group-hover:text-[#ce0f2e] transition">
                                                {{ $item->title }}
                                            </h4>
                                        </a>
                                        <div class="flex items-center justify-between text-[11px] text-[#666666] dark:text-slate-400 mt-1">
                                            <div>
                                                <span class="font-medium text-[#ce0f2e]">{{ $section->name }}</span>
                                                <span class="mx-1">|</span>
                                                <span>{{ $item->published_at?->diffForHumans() }}</span>
                                            </div>
                                            <x-share-menu :url="route('portal.article', $item->slug)" :title="$item->title" />
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif
        @endforeach

        <div class="py-4">
            <x-ad-slot :ad="$portalAds['home_between_categories'] ?? null" size="leaderboard" hint="970×120 Category Break Banner" />
        </div>

        <!-- 5. Dual 2-Column Block (Like News5 Gadgets & Science Split) -->
        @php $dualCategories = $categorySections->skip(3)->take(2); @endphp
        @if($dualCategories->isNotEmpty())
            <section class="py-8 border-t hairline-border grid grid-cols-1 lg:grid-cols-2 gap-12">
                @foreach($dualCategories as $dualCat)
                    <div>
                        <div class="flex items-center justify-between mb-5">
                            <div class="flex items-center gap-2.5">
                                <span class="w-2.5 h-2.5 bg-[#ce0f2e]"></span>
                                <h2 class="font-editorial text-2xl sm:text-3xl font-bold">{{ $dualCat->name }}</h2>
                            </div>
                            <a href="{{ route('portal.category', $dualCat->slug) }}" class="text-xs font-bold text-[#ce0f2e] hover:underline">
                                और पढ़ें →
                            </a>
                        </div>
                        <div class="divide-y hairline-border">
                            @foreach($dualCat->publishedArticles->take(4) as $item)
                                <article class="py-4 first:pt-0 flex gap-4 group">
                                    <a href="{{ route('portal.article', $item->slug) }}" class="shrink-0 w-36 aspect-video overflow-hidden bg-slate-100">
                                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
                                    </a>
                                    <div class="min-w-0 flex-1 flex flex-col justify-between">
                                        <a href="{{ route('portal.article', $item->slug) }}">
                                            <h3 class="text-base font-semibold leading-snug line-clamp-2 group-hover:text-[#ce0f2e] transition">{{ $item->title }}</h3>
                                        </a>
                                        <div class="flex items-center justify-between text-[11px] text-[#666666] dark:text-slate-400">
                                            <span>{{ $item->district ?? $dualCat->name }} • {{ $item->published_at?->diffForHumans() }}</span>
                                            <x-share-menu :url="route('portal.article', $item->slug)" :title="$item->title" />
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </section>
        @endif
    </div>

    <div class="max-w-[1600px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <x-ad-slot :ad="$homeMidAd ?? $portalAds['home_mid_banner'] ?? null" size="leaderboard" hint="970×120 Mid-Feed Banner" />
    </div>

    <div class="max-w-[1600px] w-full mx-auto px-4 sm:px-6 lg:px-8">
        <!-- 7. Web Stories Visual Strip -->
        @if($webStories->isNotEmpty())
            <section class="py-8 border-b hairline-border">
                <div class="flex items-center justify-between mb-5">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 bg-amber-500"></span>
                        <h2 class="font-editorial text-2xl sm:text-3xl font-bold">वेब स्टोरीज • Web Stories</h2>
                    </div>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    @foreach($webStories as $story)
                        <button type="button"
                                onclick='openWebStory(@json($story->title), @json($story->slides))'
                                class="relative overflow-hidden aspect-9/14 group border hairline-border text-left cursor-pointer">
                            <img src="{{ $story->cover_image }}" alt="{{ $story->title }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
                            <div class="absolute inset-0 bg-linear-to-t from-black/90 via-black/25 to-transparent"></div>
                            <span class="absolute top-2.5 left-2.5 px-2 py-0.5 bg-[#ce0f2e] text-white text-[10px] font-bold uppercase">
                                {{ $story->category_label }}
                            </span>
                            <p class="absolute bottom-3 left-3 right-3 text-white text-xs sm:text-sm font-bold leading-snug line-clamp-3">
                                {{ $story->title }}
                            </p>
                        </button>
                    @endforeach
                </div>
            </section>
        @endif

        <div class="pt-4 pb-2">
            <x-ad-slot :ad="$portalAds['home_before_latest'] ?? null" size="leaderboard" hint="970×120 Before Latest News" />
        </div>

        <!-- 8. Latest News 4-Column Editorial Grid (News5 Demo-Seven Style) -->
        <section class="py-10">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 bg-[#ce0f2e]"></span>
                    <h2 class="font-editorial text-2xl sm:text-3xl font-bold">ताज़ा खबरें • Latest News</h2>
                </div>
                <a href="{{ route('portal.search') }}" class="px-4 py-2 border hairline-border text-xs font-bold hover:border-[#ce0f2e] hover:text-[#ce0f2e] transition">
                    सभी खबरें देखें →
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-8 gap-y-10">
                @foreach($latestStories as $card)
                    <article class="group flex flex-col">
                        <a href="{{ route('portal.article', $card->slug) }}" class="block aspect-video overflow-hidden bg-slate-100 mb-3">
                            <img src="{{ $card->image_url }}" alt="{{ $card->title }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
                        </a>
                        <div class="flex items-center justify-between text-xs mb-1.5">
                            <div class="flex items-center gap-2 text-[#666666] dark:text-slate-400">
                                <a href="{{ route('portal.category', $card->category->slug) }}" class="font-medium text-[#ce0f2e] hover:underline">
                                    {{ $card->category->name }}
                                </a>
                                <span>|</span>
                                <span>{{ $card->published_at?->diffForHumans() }}</span>
                            </div>
                            <x-share-menu :url="route('portal.article', $card->slug)" :title="$card->title" />
                        </div>
                        <a href="{{ route('portal.article', $card->slug) }}">
                            <h3 class="text-lg font-semibold leading-snug group-hover:text-[#ce0f2e] transition line-clamp-2">
                                {{ $card->title }}
                            </h3>
                        </a>
                    </article>
                @endforeach
            </div>
        </section>
    </div>

    <!-- Web Story Viewer Modal -->
    <div id="web-story-modal" class="hidden fixed inset-0 z-50 bg-black/90 flex items-center justify-center p-4">
        <div class="relative w-full max-w-sm bg-[#121212] overflow-hidden border border-white/20 shadow-2xl">
            <button type="button" onclick="document.getElementById('web-story-modal').classList.add('hidden')"
                    class="absolute top-3 right-3 z-20 w-8 h-8 rounded-full bg-black/70 text-white font-bold cursor-pointer">✕</button>
            <img id="ws-image" src="" alt="Story" class="w-full h-[520px] object-cover">
            <div class="absolute inset-0 bg-linear-to-t from-black via-black/25 to-transparent pointer-events-none"></div>
            <div class="absolute bottom-0 inset-x-0 p-5 text-white">
                <p id="ws-heading" class="font-editorial text-lg font-bold leading-snug"></p>
                <p id="ws-caption" class="text-xs text-slate-300 mt-2 leading-relaxed"></p>
            </div>
        </div>
    </div>

    <script>
        let currentHeroSlide = 0;
        const totalHeroSlides = {{ $heroSlides->count() }};

        function setHeroSlide(index) {
            if (totalHeroSlides === 0) return;
            currentHeroSlide = (index + totalHeroSlides) % totalHeroSlides;
            document.querySelectorAll('[data-hero-slide]').forEach((el) => {
                const isActive = Number(el.dataset.heroSlide) === currentHeroSlide;
                el.classList.toggle('opacity-100', isActive);
                el.classList.toggle('z-10', isActive);
                el.classList.toggle('opacity-0', !isActive);
                el.classList.toggle('pointer-events-none', !isActive);
                el.classList.toggle('z-0', !isActive);
            });
            document.querySelectorAll('[data-hero-tab]').forEach((tab) => {
                const isActive = Number(tab.dataset.heroTab) === currentHeroSlide;
                tab.classList.toggle('border-l-4', isActive);
                tab.classList.toggle('border-l-[#ce0f2e]', isActive);
                tab.classList.toggle('bg-white/10', isActive);
            });
        }

        function stepHeroSlide(delta) {
            setHeroSlide(currentHeroSlide + delta);
        }

        if (totalHeroSlides > 1) {
            setInterval(() => stepHeroSlide(1), 6500);
        }

        function switchStateTab(state) {
            const biharTab = document.getElementById('state-tab-bihar');
            const jhTab = document.getElementById('state-tab-jharkhand');
            const biharBtn = document.getElementById('tab-btn-bihar');
            const jhBtn = document.getElementById('tab-btn-jharkhand');

            if (state === 'bihar') {
                biharTab.classList.remove('hidden');
                biharTab.classList.add('grid');
                jhTab.classList.add('hidden');
                jhTab.classList.remove('grid');
                biharBtn.className = 'px-4 py-1.5 text-xs font-bold uppercase tracking-wider bg-[#ce0f2e] text-white cursor-pointer transition';
                jhBtn.className = 'px-4 py-1.5 text-xs font-bold uppercase tracking-wider border hairline-border hover:border-[#ce0f2e] cursor-pointer transition';
            } else {
                jhTab.classList.remove('hidden');
                jhTab.classList.add('grid');
                biharTab.classList.add('hidden');
                biharTab.classList.remove('grid');
                jhBtn.className = 'px-4 py-1.5 text-xs font-bold uppercase tracking-wider bg-emerald-700 text-white cursor-pointer transition';
                biharBtn.className = 'px-4 py-1.5 text-xs font-bold uppercase tracking-wider border hairline-border hover:border-[#ce0f2e] cursor-pointer transition';
            }
        }

        function openWebStory(title, slides) {
            const firstSlide = Array.isArray(slides) && slides.length > 0 ? slides[0] : {};
            document.getElementById('ws-image').src = firstSlide.image || '';
            document.getElementById('ws-heading').textContent = firstSlide.heading || title;
            document.getElementById('ws-caption').textContent = firstSlide.caption || '';
            document.getElementById('web-story-modal').classList.remove('hidden');
        }

        function castPollVote(btn) {
            const url = btn.dataset.voteUrl;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const hint = document.getElementById('poll-hint');

            fetch(url, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify({})
            })
            .then(res => res.json())
            .then(data => {
                if (!data || !Array.isArray(data.options)) return;

                const totalEl = document.getElementById('poll-total-votes');
                if (totalEl) {
                    totalEl.textContent = Number(data.total_votes).toLocaleString() + ' वोट';
                    totalEl.classList.remove('hidden');
                }

                if (hint && data.message) {
                    hint.textContent = '✓ ' + data.message;
                    hint.className = 'text-[11px] mb-4 text-emerald-400 font-semibold';
                }

                data.options.forEach(opt => {
                    const card = document.querySelector('[data-poll-option="' + opt.id + '"]');
                    if (!card) return;
                    const isChosen = Number(opt.id) === Number(data.voted_option_id);

                    card.className = 'w-full text-left border px-3 py-2.5 text-xs transition cursor-pointer ' +
                        (isChosen ? 'border-amber-400 bg-white/15' : 'border-white/15 bg-white/5 hover:bg-white/10');

                    const row = card.querySelector('[data-option-row]');
                    if (row) row.classList.add('mb-1.5');

                    const check = card.querySelector('[data-check]');
                    if (check) {
                        check.textContent = isChosen ? '✓' : '○';
                        check.className = isChosen ? 'text-emerald-400' : 'text-white/40';
                    }

                    const pctEl = card.querySelector('[data-pct]');
                    if (pctEl) {
                        pctEl.textContent = opt.percentage + '%';
                        pctEl.classList.remove('hidden');
                    }

                    const barWrap = card.querySelector('[data-bar-wrap]');
                    if (barWrap) barWrap.classList.remove('hidden');

                    const barEl = card.querySelector('[data-bar]');
                    if (barEl) barEl.style.width = opt.percentage + '%';
                });
            })
            .catch(() => {});
        }
        let ytAutoTimer = null;
        let ytPaused = false;

        function slideYtCarousel(direction) {
            const track = document.getElementById('yt-video-track');
            if (!track) return;
            const step = Math.max(280, Math.floor(track.clientWidth * 0.75));
            if (direction > 0 && track.scrollLeft + track.clientWidth >= track.scrollWidth - 16) {
                track.scrollTo({ left: 0, behavior: 'smooth' });
            } else if (direction < 0 && track.scrollLeft <= 16) {
                track.scrollTo({ left: track.scrollWidth, behavior: 'smooth' });
            } else {
                track.scrollBy({ left: direction * step, behavior: 'smooth' });
            }
        }

        function filterYtChannel(slot, btn) {
            document.querySelectorAll('.yt-filter-btn').forEach(b => {
                b.className = 'yt-filter-btn px-2.5 py-1 border border-white/20 bg-white/5 text-white/80 hover:border-white cursor-pointer transition';
            });
            if (btn) {
                btn.className = 'yt-filter-btn px-2.5 py-1 border border-[#ce0f2e] bg-[#ce0f2e] text-white cursor-pointer transition';
            }
            document.querySelectorAll('[data-yt-card]').forEach(card => {
                const match = slot === 'all' || card.dataset.channelSlot === slot;
                card.classList.toggle('hidden', !match);
            });
            document.getElementById('yt-video-track')?.scrollTo({ left: 0, behavior: 'smooth' });
        }

        function playYtInline(embedUrl, title, watchUrl) {
            const wrap = document.getElementById('yt-inline-player-wrap');
            const iframe = document.getElementById('yt-inline-iframe');
            const titleEl = document.getElementById('yt-inline-title');
            if (!wrap || !iframe || !embedUrl) {
                if (watchUrl) window.open(watchUrl, '_blank');
                return;
            }
            ytPaused = true;
            iframe.src = embedUrl + (embedUrl.includes('?') ? '&' : '?') + 'autoplay=1';
            if (titleEl) titleEl.textContent = title || '';
            wrap.classList.remove('hidden');
            wrap.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        function closeYtInlinePlayer() {
            const wrap = document.getElementById('yt-inline-player-wrap');
            const iframe = document.getElementById('yt-inline-iframe');
            if (iframe) iframe.src = '';
            if (wrap) wrap.classList.add('hidden');
            ytPaused = false;
        }

        (function initYtAutoSlide() {
            const section = document.getElementById('yt-carousel-section');
            if (!section) return;
            section.addEventListener('mouseenter', () => { ytPaused = true; });
            section.addEventListener('mouseleave', () => {
                const playerOpen = !document.getElementById('yt-inline-player-wrap')?.classList.contains('hidden');
                if (!playerOpen) ytPaused = false;
            });
            ytAutoTimer = setInterval(() => {
                if (!ytPaused) slideYtCarousel(1);
            }, 5000);
        })();
    </script>
@endsection
