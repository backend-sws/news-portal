@props(['settings', 'light' => false, 'size' => 'md'])

@php
    $logoPath = $settings['site_logo'] ?? '';
    $primary = $settings['brand_name_primary'] ?? 'BHARAT';
    $accent = $settings['brand_name_accent'] ?? 'LIVE';
    $tagline = $settings['brand_tagline'] ?? '';
    $isGoldPalette = ($settings['theme_palette'] ?? 'classic_crimson') === 'bharat_gold';

    $textClass = match ($size) {
        'sm' => 'text-base sm:text-lg',
        'lg' => 'text-[17px] sm:text-2xl',
        default => 'text-base sm:text-xl',
    };

    $imgClass = match ($size) {
        'sm' => 'h-8 w-8',
        'lg' => 'h-8 w-8 sm:h-12 sm:w-12',
        default => 'h-8 w-8 sm:h-10 sm:w-10',
    };
@endphp

<span class="inline-flex items-center gap-2.5 min-w-0">
    @if(! empty($logoPath))
        <img src="{{ \App\Services\MediaStorageService::url($logoPath) }}"
             alt="{{ $primary }} {{ $accent }}"
             class="{{ $imgClass }} rounded-full object-cover shrink-0 border {{ $isGoldPalette ? 'border-[#d4af37]' : 'border-black/10 dark:border-white/15' }}">
    @endif

    <span class="flex flex-col leading-none min-w-0">
        <span class="inline-flex items-baseline gap-1 whitespace-nowrap">
            <span class="font-editorial {{ $textClass }} font-extrabold tracking-tight {{ $isGoldPalette ? ($light ? 'text-[#d4af37]' : 'text-[#b47b08] dark:text-[#d4af37]') : 'text-[#ce0f2e]' }}">{{ $primary }}</span>
            @if(! empty($accent))
                <span class="font-editorial {{ $textClass }} font-extrabold tracking-tight {{ $light ? 'text-white' : 'text-[#121212] dark:text-white' }} inline-flex items-center gap-1">
                    {{ $accent }}
                    @if($isGoldPalette)
                        <span class="inline-block w-2 h-2 rounded-full bg-[#ce0f2e]" title="Live"></span>
                    @endif
                </span>
            @endif
        </span>

        @if(! empty($tagline) && $size !== 'sm')
            <span class="hidden sm:block mt-1 text-[9px] sm:text-[10px] font-bold uppercase tracking-[0.14em] truncate {{ $light ? 'text-white/60' : 'text-[#666666] dark:text-slate-400' }}">
                {{ $tagline }}
            </span>
        @endif
    </span>
</span>
