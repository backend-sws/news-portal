@props(['url', 'title', 'text' => null, 'compact' => true])

@php $shareMessage = trim((string) ($text ?: $title)); @endphp

<div class="relative inline-flex items-center" data-share-container>
    <button type="button"
            onclick="toggleShareMenu(this, event)"
            title="Share / Copy Link"
            class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-500 dark:text-slate-400 hover:text-[#ce0f2e] dark:hover:text-[#ff4b68] transition cursor-pointer px-1.5 py-0.5">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
        </svg>
        @unless($compact)
            <span>शेयर</span>
        @endunless
    </button>

    <div data-share-menu
         class="hidden absolute right-0 bottom-full mb-1.5 z-40 w-44 bg-white dark:bg-[#191919] border hairline-border shadow-xl py-1.5 text-xs">
        <a href="https://api.whatsapp.com/send?text={{ urlencode($shareMessage."\n".$url) }}" target="_blank" rel="noopener"
           class="flex items-center gap-2 px-3 py-1.5 text-slate-800 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
            <span class="w-2 h-2 bg-emerald-500"></span> WhatsApp
        </a>
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($url) }}" target="_blank" rel="noopener"
           class="flex items-center gap-2 px-3 py-1.5 text-slate-800 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
            <span class="w-2 h-2 bg-blue-600"></span> Facebook
        </a>
        <a href="https://twitter.com/intent/tweet?text={{ urlencode($shareMessage) }}&url={{ urlencode($url) }}" target="_blank" rel="noopener"
           class="flex items-center gap-2 px-3 py-1.5 text-slate-800 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
            <span class="w-2 h-2 bg-slate-900 dark:bg-white"></span> X / Twitter
        </a>
        <a href="https://t.me/share/url?url={{ urlencode($url) }}&text={{ urlencode($shareMessage) }}" target="_blank" rel="noopener"
           class="flex items-center gap-2 px-3 py-1.5 text-slate-800 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
            <span class="w-2 h-2 bg-sky-500"></span> Telegram
        </a>
        <button type="button"
                onclick="copyNewsLink('{{ $url }}', this, event)"
                class="w-full flex items-center gap-2 px-3 py-1.5 text-left font-semibold text-[#ce0f2e] hover:bg-slate-100 dark:hover:bg-slate-800 border-t hairline-border mt-1 pt-1.5 cursor-pointer">
            <span>⧉</span> <span>Copy Link</span>
        </button>
    </div>
</div>
