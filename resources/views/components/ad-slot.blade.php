@props([
    'ad' => null,
    'size' => 'leaderboard',
    'label' => 'Advertisement',
    'hint' => '970×120 Leaderboard',
])

@php
    $showPlaceholder = ($siteSettings['show_ad_placeholders'] ?? '1') === '1';
    $imgClass = match ($size) {
        'tall_sidebar' => 'h-72 sm:h-88',
        'sidebar' => 'h-60 sm:h-68',
        'compact' => 'h-24 sm:h-28',
        default => 'h-28 sm:h-36',
    };
    $placeholderClass = match ($size) {
        'tall_sidebar' => 'min-h-[280px] sm:min-h-[340px]',
        'sidebar' => 'min-h-[240px] sm:min-h-[270px]',
        'compact' => 'min-h-[100px] sm:min-h-[116px]',
        default => 'min-h-[116px] sm:min-h-[140px]',
    };
@endphp

@if($ad)
    <div {{ $attributes->merge(['class' => 'border hairline-border bg-[#f7f7f7] dark:bg-[#191919] p-3 sm:p-4 text-center']) }}>
        <span class="block text-[10px] uppercase tracking-widest text-slate-400 mb-2">{{ $label }}</span>
        <a href="{{ $ad->target_url ?? '#' }}" target="_blank" rel="noopener" class="block overflow-hidden">
            <img src="{{ \App\Services\MediaStorageService::url($ad->image_url) }}" alt="{{ $ad->title }}" class="w-full {{ $imgClass }} object-cover hover:opacity-95 transition">
        </a>
    </div>
@elseif($showPlaceholder)
    <a href="{{ route('portal.advertise') }}"
       {{ $attributes->merge(['class' => "block border border-dashed border-slate-300 dark:border-white/20 bg-[#f7f7f7]/80 dark:bg-[#191919]/60 hover:border-[#ce0f2e] p-5 sm:p-6 text-center transition group {$placeholderClass} flex flex-col items-center justify-center gap-1"]) }}>
        <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400">{{ $label }} • {{ $hint }}</span>
        <span class="text-xs sm:text-sm font-bold text-[#121212] dark:text-white group-hover:text-[#ce0f2e]">
            यहाँ विज्ञापन के लिए स्थान उपलब्ध है • Book Ad Slot →
        </span>
    </a>
@endif
