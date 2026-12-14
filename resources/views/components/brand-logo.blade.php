@props(['settings', 'light' => false, 'size' => 'md'])

@php
    $logoPath = $settings['site_logo'] ?? '';
    $primary = $settings['brand_name_primary'] ?? 'FIRST';
    $accent = $settings['brand_name_accent'] ?? 'BIHAR';
    $tagline = $settings['brand_tagline'] ?? '';
    $textClass = match ($size) {
        'sm' => 'text-lg sm:text-xl',
        'lg' => 'text-2xl sm:text-3xl',
        default => 'text-xl sm:text-2xl',
    };
@endphp

@if(! empty($logoPath))
    <img src="{{ \App\Services\MediaStorageService::url($logoPath) }}" alt="{{ $primary }} {{ $accent }}" class="{{ $size === 'sm' ? 'h-8' : 'h-10' }} w-auto object-contain">
@else
    <span class="inline-flex items-baseline gap-1">
        <span class="font-editorial {{ $textClass }} font-extrabold tracking-tight text-[#ce0f2e]">{{ $primary }}</span>
        @if(! empty($accent))
            <span class="font-editorial {{ $textClass }} font-extrabold tracking-tight {{ $light ? 'text-white' : 'text-[#121212] dark:text-white' }}">{{ $accent }}</span>
        @endif
        @if(! empty($tagline) && $size !== 'sm')
            <span class="hidden xl:inline-block ml-2 text-[10px] font-semibold uppercase tracking-widest {{ $light ? 'text-white/50' : 'text-slate-400' }}">{{ $tagline }}</span>
        @endif
    </span>
@endif
