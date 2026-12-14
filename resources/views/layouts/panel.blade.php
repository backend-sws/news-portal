@php
    $brandFull = trim(($siteSettings['brand_name_primary'] ?? 'BHARAT').' '.($siteSettings['brand_name_accent'] ?? 'LIVE'));
    $brandMonogram = mb_substr($siteSettings['brand_name_primary'] ?? 'B', 0, 1).mb_substr($siteSettings['brand_name_accent'] ?? 'L', 0, 1);
    $themePalette = $siteSettings['theme_palette'] ?? 'classic_crimson';
@endphp
<!DOCTYPE html>
<html lang="en" class="{{ $themePalette === 'bharat_gold' ? 'theme-bharat-gold' : '' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Newsroom Desk — '.$brandFull)</title>
    @if(! empty($siteSettings['site_favicon']))
        <link rel="icon" href="{{ \App\Services\MediaStorageService::url($siteSettings['site_favicon']) }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Noto+Sans+Devanagari:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-[#f4f6f9] text-[#121212] antialiased font-sans">
    <div id="panel-shell" class="min-h-screen lg:h-screen lg:overflow-hidden flex flex-col lg:flex-row">
        <script>
            if (localStorage.getItem('fb_sidebar_collapsed') === '1') {
                document.getElementById('panel-shell').classList.add('sidebar-collapsed');
            }
        </script>

        <!-- Mobile Top Bar -->
        <div class="lg:hidden bg-[#121212] text-white px-4 py-3 flex items-center justify-between border-b border-white/10 shrink-0">
            <a href="{{ route('panel.dashboard') }}" class="flex items-center gap-2">
                <x-brand-logo :settings="$siteSettings" :light="true" size="sm" />
            </a>
            <button type="button" onclick="document.getElementById('panel-sidebar').classList.toggle('hidden')"
                    class="px-3 py-1.5 bg-white/10 text-xs font-bold cursor-pointer">
                ☰ Menu
            </button>
        </div>

        <!-- Fixed Left Collapsible Sidebar -->
        <aside id="panel-sidebar" class="hidden lg:flex w-full lg:w-72 lg:h-full bg-[#121212] text-slate-200 shrink-0 flex-col border-r border-white/10 transition-all duration-200">
            <div class="hidden lg:flex px-4 py-4 border-b border-white/10 items-center justify-between shrink-0">
                <a href="{{ route('panel.dashboard') }}" class="sidebar-brand-full flex items-center min-w-0">
                    <x-brand-logo :settings="$siteSettings" :light="true" size="sm" />
                </a>
                <a href="{{ route('panel.dashboard') }}" data-tooltip="{{ $brandFull }}"
                   class="sidebar-brand-compact hidden w-full items-center justify-center font-editorial text-lg font-extrabold text-[#ce0f2e]">
                    {{ strtoupper($brandMonogram) }}
                </a>
                <a href="{{ route('home') }}" target="_blank"
                   class="sidebar-site-btn inline-flex items-center gap-1 px-2 py-1 bg-white/5 border border-white/10 text-[11px] text-amber-400 hover:border-amber-400 font-semibold transition shrink-0">
                    <span>Site</span><span>↗</span>
                </a>
            </div>

            <div class="sidebar-user-wrap p-4 border-b border-white/10 bg-white/[0.03] shrink-0 flex items-center">
                <a href="{{ route('panel.profile.edit') }}" data-tooltip="{{ auth()->user()->name }} ({{ auth()->user()->role->label() }})" class="flex items-center gap-3 group min-w-0">
                    <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-10 h-10 rounded-full object-cover border-2 border-[#ce0f2e] shrink-0">
                    <div class="sidebar-user-meta min-w-0 flex-1">
                        <p class="text-sm font-bold text-white truncate group-hover:text-amber-300 transition">{{ auth()->user()->name }}</p>
                        <span class="inline-block mt-0.5 text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 border {{ auth()->user()->role->badgeColor() }}">
                            {{ auth()->user()->role->label() }}
                        </span>
                    </div>
                </a>
            </div>

            <!-- Sidebar Navigation with SVG Icons + Collapsed Hover Tooltips -->
            <nav class="flex-1 p-2.5 space-y-1 text-[13px] overflow-y-auto no-scrollbar">
                <p class="sidebar-section-title px-3 pt-1 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-500">Overview</p>

                <a href="{{ route('panel.dashboard') }}" data-tooltip="Dashboard & Analytics"
                   class="sidebar-nav-link flex items-center gap-3 px-3.5 py-2.5 border-l-3 transition {{ request()->routeIs('panel.dashboard') ? 'border-[#ce0f2e] bg-[#ce0f2e]/15 text-white font-bold' : 'border-transparent text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('panel.dashboard') ? 'text-[#ce0f2e]' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span class="sidebar-label truncate">Dashboard &amp; Analytics</span>
                </a>

                <a href="{{ route('panel.articles.index') }}" data-tooltip="{{ auth()->user()->canPublishDirectly() ? 'All News Articles' : 'My Articles' }}"
                   class="sidebar-nav-link flex items-center gap-3 px-3.5 py-2.5 border-l-3 transition {{ request()->routeIs('panel.articles.index') ? 'border-[#ce0f2e] bg-[#ce0f2e]/15 text-white font-bold' : 'border-transparent text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('panel.articles.index') ? 'text-[#ce0f2e]' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                    <span class="sidebar-label truncate">{{ auth()->user()->canPublishDirectly() ? 'All News Articles' : 'My Articles' }}</span>
                </a>

                <a href="{{ route('panel.articles.create') }}" data-tooltip="Write News Story"
                   class="sidebar-nav-link flex items-center gap-3 px-3.5 py-2.5 border-l-3 transition {{ request()->routeIs('panel.articles.create') ? 'border-[#ce0f2e] bg-[#ce0f2e]/15 text-white font-bold' : 'border-transparent text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('panel.articles.create') ? 'text-[#ce0f2e]' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    <span class="sidebar-label truncate">Write News Story</span>
                </a>

                @if(auth()->user()->canPublishDirectly())
                    <div class="pt-3 mt-2 border-t border-white/10">
                        <p class="sidebar-section-title px-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-500">Content &amp; Stories</p>

                        <a href="{{ route('panel.articles.review-queue') }}" data-tooltip="Approval Queue"
                           class="sidebar-nav-link flex items-center gap-3 px-3.5 py-2.5 border-l-3 transition {{ request()->routeIs('panel.articles.review-queue') ? 'border-[#ce0f2e] bg-[#ce0f2e]/15 text-white font-bold' : 'border-transparent text-slate-300 hover:bg-white/5 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('panel.articles.review-queue') ? 'text-[#ce0f2e]' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="sidebar-label truncate">Approval Queue</span>
                        </a>

                        <a href="{{ route('panel.web-stories.index') }}" data-tooltip="Web Stories"
                           class="sidebar-nav-link flex items-center gap-3 px-3.5 py-2.5 border-l-3 transition {{ request()->routeIs('panel.web-stories.*') ? 'border-[#ce0f2e] bg-[#ce0f2e]/15 text-white font-bold' : 'border-transparent text-slate-300 hover:bg-white/5 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('panel.web-stories.*') ? 'text-[#ce0f2e]' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z"/>
                            </svg>
                            <span class="sidebar-label truncate">Web Stories</span>
                        </a>

                        <a href="{{ route('panel.polls.index') }}" data-tooltip="Opinion Polls"
                           class="sidebar-nav-link flex items-center gap-3 px-3.5 py-2.5 border-l-3 transition {{ request()->routeIs('panel.polls.*') ? 'border-[#ce0f2e] bg-[#ce0f2e]/15 text-white font-bold' : 'border-transparent text-slate-300 hover:bg-white/5 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('panel.polls.*') ? 'text-[#ce0f2e]' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            <span class="sidebar-label truncate">Opinion Polls</span>
                        </a>

                        <a href="{{ route('panel.comments.index') }}" data-tooltip="Reader Comments"
                           class="sidebar-nav-link flex items-center gap-3 px-3.5 py-2.5 border-l-3 transition {{ request()->routeIs('panel.comments.*') ? 'border-[#ce0f2e] bg-[#ce0f2e]/15 text-white font-bold' : 'border-transparent text-slate-300 hover:bg-white/5 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('panel.comments.*') ? 'text-[#ce0f2e]' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                            </svg>
                            <span class="sidebar-label truncate">Reader Comments</span>
                        </a>

                        <a href="{{ route('panel.categories.index') }}" data-tooltip="Categories & Menu"
                           class="sidebar-nav-link flex items-center gap-3 px-3.5 py-2.5 border-l-3 transition {{ request()->routeIs('panel.categories.*') ? 'border-[#ce0f2e] bg-[#ce0f2e]/15 text-white font-bold' : 'border-transparent text-slate-300 hover:bg-white/5 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('panel.categories.*') ? 'text-[#ce0f2e]' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                            </svg>
                            <span class="sidebar-label truncate">Categories &amp; Menu</span>
                        </a>
                    </div>
                @endif

                @if(auth()->user()->isAdmin())
                    <div class="pt-3 mt-2 border-t border-white/10">
                        <p class="sidebar-section-title px-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-500">Admin Control</p>

                        <a href="{{ route('panel.users.applications') }}" data-tooltip="Author Applications"
                           class="sidebar-nav-link flex items-center gap-3 px-3.5 py-2.5 border-l-3 transition {{ request()->routeIs('panel.users.applications') ? 'border-[#ce0f2e] bg-[#ce0f2e]/15 text-white font-bold' : 'border-transparent text-slate-300 hover:bg-white/5 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('panel.users.applications') ? 'text-[#ce0f2e]' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                            </svg>
                            <span class="sidebar-label truncate">Author Applications</span>
                        </a>

                        <a href="{{ route('panel.users.index') }}" data-tooltip="Users"
                           class="sidebar-nav-link flex items-center gap-3 px-3.5 py-2.5 border-l-3 transition {{ request()->routeIs('panel.users.index') ? 'border-[#ce0f2e] bg-[#ce0f2e]/15 text-white font-bold' : 'border-transparent text-slate-300 hover:bg-white/5 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('panel.users.index') ? 'text-[#ce0f2e]' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span class="sidebar-label truncate">Users</span>
                        </a>

                        <a href="{{ route('panel.settings.edit') }}" data-tooltip="Site Settings & Branding"
                           class="sidebar-nav-link flex items-center gap-3 px-3.5 py-2.5 border-l-3 transition {{ request()->routeIs('panel.settings.*') ? 'border-[#ce0f2e] bg-[#ce0f2e]/15 text-white font-bold' : 'border-transparent text-slate-300 hover:bg-white/5 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('panel.settings.*') ? 'text-[#ce0f2e]' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                            </svg>
                            <span class="sidebar-label truncate">Site Settings &amp; Branding</span>
                        </a>

                        <a href="{{ route('panel.ads.index') }}" data-tooltip="Ad Spaces & Banners"
                           class="sidebar-nav-link flex items-center gap-3 px-3.5 py-2.5 border-l-3 transition {{ request()->routeIs('panel.ads.*') ? 'border-[#ce0f2e] bg-[#ce0f2e]/15 text-white font-bold' : 'border-transparent text-slate-300 hover:bg-white/5 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('panel.ads.*') ? 'text-[#ce0f2e]' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                            </svg>
                            <span class="sidebar-label truncate">Ad Spaces &amp; Banners</span>
                        </a>

                        <a href="{{ route('panel.inquiries.index') }}" data-tooltip="Contact & Ad Inquiries"
                           class="sidebar-nav-link flex items-center gap-3 px-3.5 py-2.5 border-l-3 transition {{ request()->routeIs('panel.inquiries.*') ? 'border-[#ce0f2e] bg-[#ce0f2e]/15 text-white font-bold' : 'border-transparent text-slate-300 hover:bg-white/5 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('panel.inquiries.*') ? 'text-[#ce0f2e]' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <span class="sidebar-label truncate">Contact &amp; Ad Inquiries</span>
                        </a>

                        <a href="{{ route('panel.careers.index') }}" data-tooltip="Careers & Job Posts"
                           class="sidebar-nav-link flex items-center gap-3 px-3.5 py-2.5 border-l-3 transition {{ request()->routeIs('panel.careers.*') ? 'border-[#ce0f2e] bg-[#ce0f2e]/15 text-white font-bold' : 'border-transparent text-slate-300 hover:bg-white/5 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('panel.careers.*') ? 'text-[#ce0f2e]' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <span class="sidebar-label truncate">Careers &amp; Jobs</span>
                        </a>
                    </div>
                @endif

                <div class="pt-3 mt-2 border-t border-white/10">
                    <p class="sidebar-section-title px-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-500">Account</p>

                    <a href="{{ route('panel.profile.edit') }}" data-tooltip="Profile & Password"
                       class="sidebar-nav-link flex items-center gap-3 px-3.5 py-2.5 border-l-3 transition {{ request()->routeIs('panel.profile.*') ? 'border-[#ce0f2e] bg-[#ce0f2e]/15 text-white font-bold' : 'border-transparent text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('panel.profile.*') ? 'text-[#ce0f2e]' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span class="sidebar-label truncate">Profile &amp; Password</span>
                    </a>
                </div>
            </nav>

            <div class="p-2.5 border-t border-white/10 shrink-0 bg-black/20">
                <form action="{{ route('auth.logout') }}" method="POST">
                    @csrf
                    <button type="submit" data-tooltip="Sign Out"
                            class="sidebar-nav-link w-full flex items-center gap-3 px-3.5 py-2.5 text-xs font-bold uppercase tracking-wider text-rose-400 hover:bg-rose-500/15 transition cursor-pointer">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span class="sidebar-label">Sign Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Right Column: Fixed Header + Scrollable Content + Fixed Footer -->
        <div class="flex-1 flex flex-col min-w-0 lg:h-full lg:overflow-hidden">
            <x-impersonation-banner />
            <header class="bg-white border-b hairline-border px-5 sm:px-8 py-3.5 flex flex-wrap items-center justify-between gap-4 shrink-0">
                <div class="flex items-center gap-3.5">
                    <!-- Desktop Sidebar Collapse/Expand Toggle -->
                    <button type="button" onclick="toggleAdminSidebar()" title="Toggle Sidebar Menu"
                            class="hidden lg:inline-flex items-center justify-center w-9 h-9 border hairline-border bg-[#f7f7f7] hover:border-[#ce0f2e] hover:text-[#ce0f2e] transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h10M4 18h16"/>
                        </svg>
                    </button>

                    <div>
                        <h1 class="font-editorial text-xl sm:text-2xl font-bold text-[#121212]">@yield('heading', 'Newsroom Dashboard')</h1>
                        <p class="text-xs text-[#666666] mt-0.5">
                            Beat: <strong class="text-[#121212]">{{ auth()->user()->district ?? 'पटना' }}</strong>
                            <span class="mx-1.5">•</span>
                            <span id="panel-live-clock">{{ now()->format('d M Y, h:i:s A') }}</span>
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5">
                    <a href="{{ route('home') }}" target="_blank"
                       class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 border hairline-border hover:border-[#121212] text-xs font-semibold transition">
                        <span>Portal</span>
                        <span>↗</span>
                    </a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('panel.settings.edit') }}"
                           class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 border hairline-border hover:border-[#ce0f2e] text-xs font-semibold transition">
                            <span>Site Settings</span>
                        </a>
                    @endif
                    <a href="{{ route('panel.articles.create') }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#ce0f2e] hover:bg-[#a50c25] text-white text-xs font-bold uppercase tracking-wider transition">
                        <span>+ Write News</span>
                    </a>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-5 sm:p-8">
                <div class="max-w-[1600px] mx-auto w-full">
                    <x-toast-notifications />
                    @yield('content')
                </div>
            </main>

            <footer class="bg-white border-t hairline-border px-5 sm:px-8 py-3 shrink-0 flex flex-wrap items-center justify-between gap-3 text-xs text-[#666666]">
                <div class="flex items-center gap-2">
                    <span class="font-bold text-[#121212]">{{ $siteSettings['company_name'] ?? $brandFull }}</span>
                    <span>•</span>
                    <span>&copy; {{ date('Y') }}</span>
                </div>
                <div class="flex items-center gap-4">
                    <a href="{{ route('panel.dashboard') }}" class="hover:text-[#ce0f2e] font-medium transition">Dashboard</a>
                    <a href="{{ route('panel.articles.index') }}" class="hover:text-[#ce0f2e] font-medium transition">Articles</a>
                    <a href="{{ route('panel.profile.edit') }}" class="hover:text-[#ce0f2e] font-medium transition">Profile &amp; Password</a>
                </div>
            </footer>
        </div>
    </div>

    <!-- Fixed Floating Sidebar Tooltip (Shown on Hover When Collapsed) -->
    <div id="sidebar-floating-tooltip"
         class="hidden fixed z-[120] px-3 py-1.5 bg-[#121212] text-white text-xs font-bold border border-white/15 border-l-3 border-l-[#ce0f2e] shadow-xl pointer-events-none whitespace-nowrap">
    </div>

    <script>
        function toggleAdminSidebar() {
            const shell = document.getElementById('panel-shell');
            const isCollapsed = shell.classList.toggle('sidebar-collapsed');
            localStorage.setItem('fb_sidebar_collapsed', isCollapsed ? '1' : '0');
            document.getElementById('sidebar-floating-tooltip')?.classList.add('hidden');
        }

        (function () {
            const shell = document.getElementById('panel-shell');
            const tooltip = document.getElementById('sidebar-floating-tooltip');

            document.querySelectorAll('#panel-sidebar [data-tooltip]').forEach((item) => {
                item.addEventListener('mouseenter', () => {
                    if (!shell.classList.contains('sidebar-collapsed') || window.innerWidth < 1024) {
                        return;
                    }
                    const rect = item.getBoundingClientRect();
                    tooltip.textContent = item.dataset.tooltip;
                    tooltip.style.left = (rect.right + 10) + 'px';
                    tooltip.style.top = (rect.top + rect.height / 2) + 'px';
                    tooltip.style.transform = 'translateY(-50%)';
                    tooltip.classList.remove('hidden');
                });

                item.addEventListener('mouseleave', () => {
                    tooltip.classList.add('hidden');
                });
            });

            const clockEl = document.getElementById('panel-live-clock');
            if (clockEl) {
                const tick = () => {
                    clockEl.textContent = new Date().toLocaleString('en-IN', {
                        day: '2-digit', month: 'short', year: 'numeric',
                        hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true
                    });
                };
                tick();
                setInterval(tick, 1000);
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
