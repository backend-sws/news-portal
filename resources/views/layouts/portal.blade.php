@php
    $brandFull = trim(($siteSettings['brand_name_primary'] ?? 'BHARAT').' '.($siteSettings['brand_name_accent'] ?? 'LIVE'));
    $themePalette = $siteSettings['theme_palette'] ?? 'classic_crimson';
@endphp
<!DOCTYPE html>
<html lang="hi" class="{{ $themePalette === 'bharat_gold' ? 'theme-bharat-gold' : '' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $brandFull.' — '.($siteSettings['site_title_suffix'] ?? 'बिहार-झारखंड न्यूज़'))</title>
    <meta name="description" content="@yield('meta_description', $siteSettings['footer_about'] ?? '')">
    @if(! empty($siteSettings['site_favicon']))
        <link rel="icon" href="{{ \App\Services\MediaStorageService::url($siteSettings['site_favicon']) }}">
    @endif
    @yield('meta_tags')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Noto+Sans+Devanagari:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600&family=Tiro+Devanagari+Hindi:ital@0;1&family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        if (localStorage.getItem('fb_theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
</head>
<body class="bg-white dark:bg-[#0b0b0c] text-[#121212] dark:text-gray-100 antialiased font-sans">
    <x-impersonation-banner />
    @yield('reading_progress')

    <!-- Tier 1: Top Utility Bar (Live Weather + Real-Time Clock) -->
    <div class="bg-white dark:bg-[#121212] border-b hairline-border text-xs text-[#666666] dark:text-slate-400">
        <div class="max-w-[1600px] w-full mx-auto px-3 sm:px-6 lg:px-8 h-10 sm:h-11 flex items-center justify-between gap-2 sm:gap-4">
            <div class="flex items-center gap-2 sm:gap-4 min-w-0 flex-1 overflow-hidden">
                <span class="inline-flex items-center gap-1 sm:gap-1.5 font-semibold text-[#121212] dark:text-slate-200 whitespace-nowrap shrink-0 text-[11px] sm:text-xs" title="Live Weather via Open-Meteo">
                    <span>{{ $weather['icon'] ?? '☀' }}</span>
                    <span>{{ $weather['city'] ?? 'पटना' }} {{ $weather['temperature'] ?? '24°C' }}</span>
                    <span class="hidden sm:inline text-slate-400">({{ $weather['condition'] ?? 'Clear' }})</span>
                </span>
                <span class="text-slate-300 dark:text-slate-700 shrink-0">|</span>
                <span id="live-portal-clock" class="font-medium text-[#121212] dark:text-slate-200 truncate text-[11px] sm:text-xs">
                    {{ now()->format('D, d M Y • h:i:s A') }}
                </span>
                <span class="hidden xl:inline text-slate-300 dark:text-slate-700">|</span>
                <div class="hidden xl:flex items-center gap-3 overflow-x-auto no-scrollbar">
                    <span class="text-[11px] uppercase tracking-wider font-semibold text-slate-400">ज़िले:</span>
                    @foreach(array_slice($popularDistricts ?? [], 0, 5) as $dist)
                        <a href="{{ route('portal.search', ['district' => $dist]) }}" class="hover:text-[#ce0f2e] font-medium transition whitespace-nowrap">
                            {{ $dist }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-4 shrink-0 text-[11px] sm:text-xs">
                @auth
                    <a href="{{ route('panel.dashboard') }}" class="font-semibold text-[#ce0f2e] hover:underline whitespace-nowrap">
                        <span class="hidden sm:inline">Newsroom </span>Desk<span class="hidden md:inline"> ({{ auth()->user()->role->label() }})</span>
                    </a>
                @else
                    <a href="{{ route('auth.apply') }}" class="hidden sm:inline font-semibold hover:text-[#ce0f2e] transition whitespace-nowrap">
                        रिपोर्टर बनें
                    </a>
                    <a href="{{ route('auth.login') }}" class="font-semibold text-[#121212] dark:text-slate-200 hover:text-[#ce0f2e] transition whitespace-nowrap">
                        My Account
                    </a>
                @endauth

                <button type="button" onclick="toggleDarkMode()" title="Toggle Dark Mode"
                        class="inline-flex items-center gap-1.5 px-2 py-1 border hairline-border text-[11px] font-semibold hover:border-[#ce0f2e] transition cursor-pointer">
                    <span class="dark:hidden">☾ Dark</span>
                    <span class="hidden dark:inline text-amber-400">☀ Light</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Tier 2 & 3 Sticky Header -->
    <header class="sticky top-0 z-40 bg-white dark:bg-[#121212] shadow-xs">
        <div class="border-b hairline-border">
            <div class="max-w-[1600px] w-full mx-auto px-3 sm:px-6 lg:px-8 h-16 sm:h-20 flex items-center justify-between gap-2 sm:gap-4">
                <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                    <button type="button" onclick="document.getElementById('mobile-nav-drawer').classList.remove('hidden')"
                            class="lg:hidden p-2 border hairline-border text-[#121212] dark:text-white cursor-pointer shrink-0" aria-label="Menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <a href="{{ route('home') }}" class="flex items-center min-w-0">
                        <x-brand-logo :settings="$siteSettings" size="lg" />
                    </a>
                </div>

                <form action="{{ route('portal.search') }}" method="GET" class="hidden md:flex flex-1 max-w-2xl mx-4 items-center border hairline-border bg-[#f7f7f7] dark:bg-[#191919] focus-within:border-[#ce0f2e] transition">
                    <svg class="w-4 h-4 text-slate-400 ml-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="बिहार, झारखंड, राजनीति या ज़िले की खबर खोजें..."
                        class="w-full bg-transparent px-3 py-2.5 text-sm text-[#121212] dark:text-white placeholder:text-slate-400 focus:outline-none"
                    >
                    <button type="submit" class="bg-[#121212] dark:bg-[#ce0f2e] text-white px-5 py-2.5 text-xs font-bold uppercase tracking-wider hover:bg-[#ce0f2e] transition cursor-pointer shrink-0">
                        खोजें
                    </button>
                </form>

                <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                    <button type="button" onclick="openSearchModal()" title="Quick Search"
                            class="p-2 sm:p-2.5 border hairline-border text-[#121212] dark:text-white hover:border-[#ce0f2e] hover:text-[#ce0f2e] transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>

                    <button type="button" onclick="document.getElementById('live-tv-modal')?.classList.remove('hidden')"
                            class="inline-flex items-center gap-1.5 sm:gap-2 bg-[#ce0f2e] hover:bg-[#a50c25] text-white px-2.5 py-2 sm:px-4 sm:py-2.5 text-[11px] sm:text-sm font-bold tracking-wide transition cursor-pointer whitespace-nowrap">
                        <span class="w-2 h-2 rounded-full bg-white animate-ping"></span>
                        <span>LIVE TV</span>
                    </button>
                </div>
            </div>
        </div>

        <nav class="bg-[#ce0f2e] text-[#fae7ea]">
            <div class="max-w-[1600px] w-full mx-auto px-3 sm:px-6 lg:px-8 h-12 sm:h-14 flex items-center justify-between gap-4">
                <div class="flex items-center gap-1 overflow-x-auto no-scrollbar h-full min-w-0 flex-1">
                    <a href="{{ route('home') }}"
                       class="px-4 h-full inline-flex items-center text-sm font-bold whitespace-nowrap transition {{ request()->routeIs('home') ? 'bg-black/20 text-white' : 'hover:bg-black/10 hover:text-white' }}">
                        होम
                    </a>
                    @foreach($navCategories ?? [] as $navCat)
                        <a href="{{ route('portal.category', $navCat->slug) }}"
                           class="px-4 h-full inline-flex items-center text-sm font-semibold whitespace-nowrap transition {{ request()->is('category/'.$navCat->slug) ? 'bg-black/20 text-white' : 'hover:bg-black/10 hover:text-white' }}">
                            {{ $navCat->name }}
                        </a>
                    @endforeach
                </div>
                <a href="{{ route('portal.search') }}" class="hidden xl:inline-flex items-center gap-1 text-xs font-bold text-white/95 hover:text-white whitespace-nowrap">
                    सभी ज़िले →
                </a>
            </div>
        </nav>
    </header>

    @if(($breakingTicker ?? collect())->isNotEmpty())
        <div class="bg-[#121212] text-white border-b border-slate-800 overflow-hidden">
            <div class="max-w-[1600px] w-full mx-auto px-4 sm:px-6 lg:px-8 flex items-center h-9">
                <span class="shrink-0 bg-[#ce0f2e] text-white text-[11px] font-bold px-2.5 py-0.5 mr-4 tracking-wider uppercase">
                    BREAKING
                </span>
                <div class="overflow-hidden flex-1 min-w-0 relative">
                    <div class="animate-ticker gap-10 text-xs font-medium">
                        @foreach($breakingTicker as $tickerItem)
                            <a href="{{ route('portal.article', $tickerItem->slug) }}" class="hover:text-amber-300 whitespace-nowrap flex items-center gap-2">
                                <span class="w-1.5 h-1.5 bg-[#ce0f2e]"></span>
                                {{ $tickerItem->title }}
                            </a>
                        @endforeach
                        @foreach($breakingTicker as $tickerItem)
                            <a href="{{ route('portal.article', $tickerItem->slug) }}" class="hover:text-amber-300 whitespace-nowrap flex items-center gap-2">
                                <span class="w-1.5 h-1.5 bg-[#ce0f2e]"></span>
                                {{ $tickerItem->title }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main class="w-full">
        <x-toast-notifications />
        @yield('content')
    </main>

    <!-- Pre-Footer Ad Slot -->
    <div class="max-w-[1600px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <x-ad-slot :ad="$footerAd ?? null" size="leaderboard" hint="970×120 Pre-Footer Banner" />
    </div>

    <!-- Editorial Dark Footer with Brand Logo, Company Info & Social SVG Icons -->
    <footer class="bg-[#121212] text-white mt-10 border-t-4 border-[#ce0f2e]">
        <div class="max-w-[1600px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-white/15">
                <!-- Brand Logo + Company Info + Social Icons -->
                <div class="lg:col-span-4 space-y-4">
                    <a href="{{ route('home') }}" class="inline-block">
                        <x-brand-logo :settings="$siteSettings" :light="true" size="lg" />
                    </a>
                    <p class="text-sm text-white/65 leading-relaxed">
                        {{ $siteSettings['footer_about'] ?? '' }}
                    </p>
                    <div class="text-xs text-white/60 space-y-1 pt-1">
                        @if(! empty($siteSettings['office_address']))
                            <p>📍 {{ $siteSettings['office_address'] }}</p>
                        @endif
                        @if(! empty($siteSettings['contact_email']))
                            <p>✉ {{ $siteSettings['contact_email'] }} @if(! empty($siteSettings['contact_phone'])) • 📞 {{ $siteSettings['contact_phone'] }} @endif</p>
                        @endif
                    </div>

                    <!-- Social Media SVG Icons -->
                    <div class="flex flex-wrap items-center gap-2.5 pt-2">
                        @if(! empty($siteSettings['social_facebook']))
                            <a href="{{ $siteSettings['social_facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook"
                               class="w-9 h-9 border border-white/15 bg-white/5 hover:bg-[#ce0f2e] hover:border-[#ce0f2e] flex items-center justify-center transition">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M13.5 9H16l-.5 3h-2v9h-3v-9H9V9h1.5V7.2C10.5 4.9 11.9 3.5 14.3 3.5c1 0 1.9.1 1.9.1v2.6h-1.3c-1.1 0-1.4.6-1.4 1.4V9z"/></svg>
                            </a>
                        @endif
                        @if(! empty($siteSettings['social_twitter']))
                            <a href="{{ $siteSettings['social_twitter'] }}" target="_blank" rel="noopener" aria-label="X / Twitter"
                               class="w-9 h-9 border border-white/15 bg-white/5 hover:bg-[#ce0f2e] hover:border-[#ce0f2e] flex items-center justify-center transition">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            </a>
                        @endif
                        @if(! empty($siteSettings['social_instagram']))
                            <a href="{{ $siteSettings['social_instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram" title="Instagram"
                               class="w-9 h-9 border border-white/15 bg-white/5 hover:bg-[#ce0f2e] hover:border-[#ce0f2e] flex items-center justify-center transition">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3z"/></svg>
                            </a>
                        @endif
                        @if(! empty($siteSettings['social_instagram_2']))
                            <a href="{{ $siteSettings['social_instagram_2'] }}" target="_blank" rel="noopener" aria-label="Instagram 2" title="Instagram (Channel 2)"
                               class="relative w-9 h-9 border border-white/15 bg-white/5 hover:bg-[#ce0f2e] hover:border-[#ce0f2e] flex items-center justify-center transition">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3z"/></svg>
                                <span class="absolute -top-1 -right-1 px-1 bg-amber-400 text-[#121212] text-[8px] font-extrabold leading-tight">2</span>
                            </a>
                        @endif
                        @if(! empty($siteSettings['social_youtube']))
                            <a href="{{ $siteSettings['social_youtube'] }}" target="_blank" rel="noopener" aria-label="YouTube" title="YouTube"
                               class="w-9 h-9 border border-white/15 bg-white/5 hover:bg-[#ce0f2e] hover:border-[#ce0f2e] flex items-center justify-center transition">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2C0 8.1 0 12 0 12s0 3.9.5 5.8a3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1c.5-1.9.5-5.8.5-5.8s0-3.9-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>
                            </a>
                        @endif
                        @if(! empty($siteSettings['social_youtube_2']))
                            <a href="{{ $siteSettings['social_youtube_2'] }}" target="_blank" rel="noopener" aria-label="YouTube 2" title="YouTube (Channel 2)"
                               class="relative w-9 h-9 border border-white/15 bg-white/5 hover:bg-[#ce0f2e] hover:border-[#ce0f2e] flex items-center justify-center transition">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2C0 8.1 0 12 0 12s0 3.9.5 5.8a3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1c.5-1.9.5-5.8.5-5.8s0-3.9-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>
                                <span class="absolute -top-1 -right-1 px-1 bg-amber-400 text-[#121212] text-[8px] font-extrabold leading-tight">2</span>
                            </a>
                        @endif
                        @if(! empty($siteSettings['social_whatsapp']))
                            <a href="{{ $siteSettings['social_whatsapp'] }}" target="_blank" rel="noopener" aria-label="WhatsApp"
                               class="w-9 h-9 border border-white/15 bg-white/5 hover:bg-emerald-600 hover:border-emerald-600 flex items-center justify-center transition">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2m5.8 14.2c-.2.7-1.4 1.3-2 1.4-.5.1-1.2.1-2-.2-1.8-.6-3.3-2-4.6-3.6-1-1.3-1.6-2.7-1.5-4.1.1-.8.5-1.5 1.1-1.8.3-.2.7-.2 1-.1l.6.1c.2 0 .4.2.5.4l.8 1.9c.1.2.1.5 0 .7l-.4.6c-.2.2-.2.4 0 .7.6 1 1.5 1.9 2.5 2.4.2.1.5.1.7-.1l.6-.7c.2-.2.5-.2.7-.1l1.8.9c.2.1.4.3.4.6-.1.4-.1.8-.2 1z"/></svg>
                            </a>
                        @endif
                        @if(! empty($siteSettings['social_telegram']))
                            <a href="{{ $siteSettings['social_telegram'] }}" target="_blank" rel="noopener" aria-label="Telegram"
                               class="w-9 h-9 border border-white/15 bg-white/5 hover:bg-sky-500 hover:border-sky-500 flex items-center justify-center transition">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M9.78 18.65l.28-4.23 7.68-6.92c.34-.31-.07-.46-.52-.19L7.74 13.3 3.64 12c-.88-.25-.89-.86.2-1.3l15.97-6.16c.73-.33 1.43.18 1.15 1.3l-2.72 12.81c-.19.91-.74 1.13-1.5.71L12.6 16.3l-1.99 1.93c-.23.23-.42.42-.83.42z"/></svg>
                            </a>
                        @endif
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <h3 class="text-xs font-semibold uppercase tracking-widest text-white/50 mb-4">मुख्य श्रेणियाँ</h3>
                    <ul class="space-y-2.5 text-sm text-white/80">
                        @foreach(($navCategories ?? collect())->take(6) as $cat)
                            <li>
                                <a href="{{ route('portal.category', $cat->slug) }}" class="hover:text-[#ce0f2e] transition">{{ $cat->name }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="lg:col-span-2">
                    <h3 class="text-xs font-semibold uppercase tracking-widest text-white/50 mb-4">प्रमुख ज़िले</h3>
                    <ul class="space-y-2.5 text-sm text-white/80">
                        @foreach(array_slice($popularDistricts ?? [], 0, 6) as $dist)
                            <li>
                                <a href="{{ route('portal.search', ['district' => $dist]) }}" class="hover:text-[#ce0f2e] transition">{{ $dist }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="lg:col-span-4">
                    <h3 class="text-xs font-semibold uppercase tracking-widest text-white/50 mb-4">न्यूज़रूम व त्वरित खोज</h3>
                    <p class="text-sm text-white/65 mb-4">हर ज़िले की खबरें, वीडियो रिपोर्ट और वेब स्टोरीज तुरंत खोजें।</p>
                    <form action="{{ route('portal.search') }}" method="GET" class="flex items-stretch mb-5">
                        <input type="text" name="q" placeholder="कोई विषय या खबर खोजें..."
                               class="flex-1 bg-white/10 border border-white/20 px-4 py-2.5 text-sm text-white placeholder:text-white/50 focus:outline-none focus:border-[#ce0f2e]">
                        <button type="submit" class="bg-[#ce0f2e] hover:bg-[#a50c25] text-white px-5 py-2.5 text-xs font-bold uppercase tracking-wider cursor-pointer transition">
                            Search
                        </button>
                    </form>
                    <ul class="flex flex-wrap gap-4 text-xs text-white/75">
                        <li><a href="{{ route('portal.contact') }}" class="hover:text-[#ce0f2e] font-semibold">Contact Us</a></li>
                        <li><a href="{{ route('portal.advertise') }}" class="text-amber-400 hover:underline font-semibold">Advertise With Us</a></li>
                        <li><a href="{{ route('portal.careers') }}" class="hover:text-[#ce0f2e] font-semibold">Careers / Jobs</a></li>
                        <li><a href="{{ route('auth.apply') }}" class="hover:text-[#ce0f2e]">रिपोर्टर बनें</a></li>
                        <li><a href="{{ route('auth.login') }}" class="hover:text-[#ce0f2e]">Staff Login</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-white/50">
                <span>&copy; {{ date('Y') }} {{ $siteSettings['company_name'] ?? $brandFull }}. All rights reserved.</span>
                <div class="flex flex-wrap items-center gap-5">
                    <a href="{{ route('portal.privacy') }}" class="hover:text-white">Privacy Policy</a>
                    <a href="{{ route('portal.terms') }}" class="hover:text-white">Terms &amp; Conditions</a>
                    <a href="{{ route('portal.sitemap') }}" target="_blank" class="hover:text-white">Sitemap (XML)</a>
                    <a href="{{ route('portal.contact') }}" class="hover:text-white">Contact</a>
                    <a href="{{ route('portal.advertise') }}" class="hover:text-white">Advertise</a>
                    <a href="{{ route('portal.careers') }}" class="hover:text-white">Careers</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Full-Viewport Search Modal -->
    <div id="uc-search-modal" class="hidden fixed inset-0 z-50 bg-white dark:bg-[#0b0b0c] flex flex-col items-center justify-center p-6">
        <button type="button" onclick="closeSearchModal()"
                class="absolute top-6 right-6 text-3xl font-light text-slate-500 hover:text-[#ce0f2e] cursor-pointer">×</button>
        <div class="w-full max-w-3xl">
            <h2 class="font-editorial text-3xl sm:text-4xl font-bold text-center mb-8">Search News</h2>
            <form action="{{ route('portal.search') }}" method="GET" class="flex items-center border-b-2 border-[#121212] dark:border-white pb-3">
                <svg class="w-6 h-6 text-[#ce0f2e] mr-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input id="modal-search-input" type="text" name="q" value="{{ request('q') }}" placeholder="Type your keyword or district..."
                       class="w-full bg-transparent text-xl sm:text-2xl font-medium focus:outline-none">
                <button type="submit" class="bg-[#ce0f2e] text-white px-6 py-2.5 text-xs font-bold uppercase tracking-wider cursor-pointer">
                    खोजें
                </button>
            </form>
            <div class="mt-6 flex flex-wrap items-center justify-center gap-2 text-xs">
                <span class="text-slate-400 font-semibold uppercase tracking-wider mr-1">Popular Districts:</span>
                @foreach(array_slice($popularDistricts ?? [], 0, 8) as $dist)
                    <a href="{{ route('portal.search', ['district' => $dist]) }}" class="px-3 py-1 border hairline-border hover:border-[#ce0f2e] hover:text-[#ce0f2e] transition">
                        {{ $dist }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Mobile Drawer -->
    <div id="mobile-nav-drawer" class="hidden fixed inset-0 z-50 bg-black/60">
        <div class="w-72 bg-white dark:bg-[#121212] h-full p-5 flex flex-col justify-between overflow-y-auto">
            <div>
                <div class="flex items-center justify-between pb-4 border-b hairline-border mb-4">
                    <x-brand-logo :settings="$siteSettings" size="sm" />
                    <button type="button" onclick="document.getElementById('mobile-nav-drawer').classList.add('hidden')" class="text-xl font-bold cursor-pointer">✕</button>
                </div>
                <form action="{{ route('portal.search') }}" method="GET" class="mb-4 flex border hairline-border">
                    <input type="text" name="q" placeholder="खबर खोजें..." class="w-full px-3 py-2 text-sm bg-transparent focus:outline-none">
                    <button type="submit" class="bg-[#ce0f2e] text-white px-3 text-xs font-bold">Go</button>
                </form>
                <div class="space-y-1 text-sm font-semibold">
                    <a href="{{ route('home') }}" class="block py-2 border-b hairline-border">होम</a>
                    @foreach($navCategories ?? [] as $navCat)
                        <a href="{{ route('portal.category', $navCat->slug) }}" class="block py-2 border-b hairline-border hover:text-[#ce0f2e]">{{ $navCat->name }}</a>
                    @endforeach
                </div>
            </div>
            <div class="pt-4 space-y-2 text-xs">
                <a href="{{ route('auth.apply') }}" class="block text-center py-2.5 bg-[#121212] text-white font-bold">रिपोर्टर बनें (Apply)</a>
                <a href="{{ route('auth.login') }}" class="block text-center py-2.5 bg-[#ce0f2e] text-white font-bold">Newsroom Login</a>
            </div>
        </div>
    </div>

    <!-- Live TV Modal -->
    <div id="live-tv-modal" class="hidden fixed inset-0 z-50 bg-black/85 flex items-center justify-center p-4">
        <div class="bg-[#121212] border border-white/15 max-w-4xl w-full overflow-hidden shadow-2xl">
            <div class="px-5 py-3.5 border-b border-white/10 flex items-center justify-between">
                <div class="flex items-center gap-2 text-white font-bold text-sm">
                    <span class="w-2 h-2 rounded-full bg-[#ce0f2e] animate-ping"></span>
                    {{ $brandFull }} LIVE TV
                </div>
                <button type="button" onclick="document.getElementById('live-tv-modal').classList.add('hidden')" class="text-slate-400 hover:text-white text-lg font-bold cursor-pointer">✕</button>
            </div>
            <div class="aspect-video bg-black flex items-center justify-center">
                @if(! empty($liveTvUrl))
                    <iframe src="{{ $liveTvUrl }}" class="w-full h-full" allowfullscreen></iframe>
                @else
                    <div class="text-center text-slate-400 p-6">
                        <p class="text-base font-bold text-white mb-1">Live Broadcast Standby</p>
                        <p class="text-xs">Admin can configure the Live TV embed URL in Site Settings.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        function updateLiveClock() {
            const el = document.getElementById('live-portal-clock');
            if (!el) return;
            const now = new Date();
            el.textContent = now.toLocaleString('en-IN', {
                weekday: 'short',
                day: '2-digit',
                month: 'short',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true
            });
        }
        updateLiveClock();
        setInterval(updateLiveClock, 1000);

        function toggleDarkMode() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('fb_theme', isDark ? 'dark' : 'light');
        }

        function openSearchModal() {
            const modal = document.getElementById('uc-search-modal');
            modal.classList.remove('hidden');
            setTimeout(() => document.getElementById('modal-search-input')?.focus(), 50);
        }

        function closeSearchModal() {
            document.getElementById('uc-search-modal')?.classList.add('hidden');
        }

        function toggleShareMenu(btn, event) {
            event.preventDefault();
            event.stopPropagation();
            const container = btn.closest('[data-share-container]');
            const menu = container.querySelector('[data-share-menu]');
            const isHidden = menu.classList.contains('hidden');

            document.querySelectorAll('[data-share-menu]').forEach(el => el.classList.add('hidden'));
            if (isHidden) {
                menu.classList.remove('hidden');
            }
        }

        function copyNewsLink(url, btn, event) {
            event.preventDefault();
            event.stopPropagation();
            navigator.clipboard.writeText(url).then(() => {
                const label = btn.querySelector('span:last-child');
                if (label) {
                    const orig = label.textContent;
                    label.textContent = 'Copied!';
                    setTimeout(() => { label.textContent = orig; }, 1600);
                }
            });
        }

        document.addEventListener('click', () => {
            document.querySelectorAll('[data-share-menu]').forEach(el => el.classList.add('hidden'));
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeSearchModal();
                document.getElementById('live-tv-modal')?.classList.add('hidden');
                document.getElementById('web-story-modal')?.classList.add('hidden');
            }
        });
    </script>
</body>
</html>
