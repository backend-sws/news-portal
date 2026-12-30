@extends('layouts.portal')

@php $brandFull = trim(($siteSettings['brand_name_primary'] ?? 'BHARAT').' '.($siteSettings['brand_name_accent'] ?? 'LIVE')); @endphp
@section('title', ($article->meta_title ?: $article->title) . ' — ' . $brandFull)
@section('meta_description', $article->meta_description ?: $article->excerpt)

@section('meta_tags')
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $article->meta_title ?: $article->title }}">
    <meta property="og:description" content="{{ $article->meta_description ?: $article->excerpt }}">
    <meta property="og:image" content="{{ $article->image_url }}">
@endsection

@section('reading_progress')
    <div id="reading-progress" class="fixed top-0 left-0 h-1 bg-[#ce0f2e] z-50 transition-all duration-75" style="width: 0%"></div>
@endsection

@section('content')
    @if($isPreview ?? false)
        <div class="bg-amber-400 text-[#121212] border-b border-amber-500">
            <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs font-bold">
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 bg-[#121212] text-white uppercase">Admin Preview</span>
                    <span>Status: {{ $article->status->label() }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('panel.articles.edit', $article) }}" class="px-3 py-1 bg-white text-[#121212] hover:bg-slate-100">← Edit Story</a>
                    @if(auth()->user()?->canPublishDirectly() && ! $article->isPublished())
                        <form action="{{ route('panel.articles.publish', $article) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-1 bg-emerald-700 text-white hover:bg-emerald-800 cursor-pointer">✓ Approve &amp; Publish</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <div class="max-w-[1600px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <article class="lg:col-span-8 border-b lg:border-b-0 lg:border-r hairline-border lg:pr-10">
                <nav class="text-xs text-[#666666] dark:text-slate-400 mb-4 flex flex-wrap items-center gap-2 uppercase tracking-wider font-semibold">
                    <a href="{{ route('home') }}" class="hover:text-[#ce0f2e]">होम</a>
                    <span>/</span>
                    <a href="{{ route('portal.category', $article->category->slug) }}" class="text-[#ce0f2e] hover:underline">
                        {{ $article->category->name }}
                    </a>
                    @if($article->district)
                        <span>/</span>
                        <a href="{{ route('portal.search', ['district' => $article->district]) }}" class="hover:text-[#ce0f2e]">{{ $article->district }}</a>
                    @endif
                </nav>

                <h1 class="font-editorial text-2xl sm:text-4xl lg:text-[40px] font-bold leading-[1.2] tracking-tight">
                    {{ $article->title }}
                </h1>

                @if($article->excerpt)
                    <p class="mt-4 text-base sm:text-lg text-[#666666] dark:text-slate-300 leading-relaxed">
                        {{ $article->excerpt }}
                    </p>
                @endif

                <!-- Author & Publish Metadata -->
                <div class="mt-6 py-4 border-y hairline-border flex flex-wrap items-center justify-between gap-4">
                    <a href="{{ route('portal.author', $article->author) }}" class="flex items-center gap-3 group">
                        <img src="{{ $article->author->avatar_url }}" alt="{{ $article->author->name }}" class="w-11 h-11 rounded-full object-cover border hairline-border">
                        <div>
                            <p class="text-sm font-bold group-hover:text-[#ce0f2e] transition">{{ $article->author->name }}</p>
                            <p class="text-xs text-[#666666] dark:text-slate-400">
                                {{ $article->author->designation ?? 'Staff Reporter' }}
                                @if($article->district) • {{ $article->district }} @endif
                            </p>
                        </div>
                    </a>
                    <div class="text-xs text-[#666666] dark:text-slate-400 sm:text-right">
                        <p class="font-medium">{{ $article->published_at?->format('d M Y, h:i A') ?? 'Not published yet' }}</p>
                        <p>{{ $article->reading_time }} min read • {{ number_format($article->views_count) }} readers • Avg {{ $article->avg_read_minutes }} min</p>
                    </div>
                </div>

                <!-- Social Share + Copy Link Bar -->
                <div class="my-5 flex flex-wrap items-center gap-2 text-xs">
                    <span class="font-bold uppercase tracking-wider text-[#666666] dark:text-slate-400 mr-1">Share:</span>
                    <a href="https://api.whatsapp.com/send?text={{ urlencode($article->share_text."\n".url()->current()) }}" target="_blank" rel="noopener"
                       class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold transition">WhatsApp</a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener"
                       class="px-3.5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold transition">Facebook</a>
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->share_text) }}&url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener"
                       class="px-3.5 py-2 bg-[#121212] hover:bg-slate-800 text-white font-bold transition border border-white/15">X / Twitter</a>
                    <a href="https://t.me/share/url?url={{ urlencode(url()->current()) }}&text={{ urlencode($article->share_text) }}" target="_blank" rel="noopener"
                       class="px-3.5 py-2 bg-sky-600 hover:bg-sky-700 text-white font-bold transition">Telegram</a>
                    <button type="button" onclick="copyArticleUrl(this)"
                            class="px-3.5 py-2 border hairline-border hover:border-[#ce0f2e] hover:text-[#ce0f2e] font-bold transition cursor-pointer">
                        ⧉ Copy Link
                    </button>
                </div>

                <x-ad-slot :ad="$portalAds['article_top_banner'] ?? null" size="compact" hint="728×90 Above Story Banner" class="my-6" />

                <!-- Inline Video Player (Plays directly on News Detail Page!) -->
                @if($article->embed_video_url)
                    <div id="video-player" class="my-6 bg-[#121212] border border-white/10">
                        <div class="px-4 py-2.5 border-b border-white/10 flex items-center justify-between text-xs text-white">
                            <div class="flex items-center gap-2 font-bold">
                                <span class="w-2 h-2 rounded-full bg-[#ce0f2e] animate-pulse"></span>
                                <span>VIDEO NEWS REPORT</span>
                            </div>
                            <span class="text-white/60">Playing inline</span>
                        </div>
                        <div class="aspect-video w-full bg-black">
                            @if($article->isDirectVideoFile())
                                <video controls class="w-full h-full" poster="{{ $article->image_url }}">
                                    <source src="{{ $article->embed_video_url }}">
                                </video>
                            @else
                                <iframe
                                    src="{{ $article->embed_video_url }}"
                                    title="{{ $article->title }}"
                                    class="w-full h-full"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    allowfullscreen>
                                </iframe>
                            @endif
                        </div>
                    </div>
                @else
                    <figure class="my-6">
                        <div class="relative overflow-hidden bg-slate-100">
                            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full max-h-[520px] object-cover">

                            @if($article->audio_stream_url)
                                <!-- Bharat Live Crimson Thumbnail Audio Overlay Pill -->
                                <div class="absolute bottom-3 right-3 z-20 flex items-center gap-2">
                                    <button type="button" id="audio-toggle-btn" onclick="toggleArticleAudio()"
                                            class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-[#ce0f2e] hover:bg-[#a50c25] text-white shadow-xl text-xs font-bold cursor-pointer transition">
                                        <span id="audio-play-icon">▶</span>
                                        <span id="audio-eq" class="inline-flex items-end gap-0.5 h-3">
                                            <span class="w-0.5 h-1.5 bg-white/90 transition-all"></span>
                                            <span class="w-0.5 h-3 bg-white transition-all"></span>
                                            <span class="w-0.5 h-2 bg-white/90 transition-all"></span>
                                        </span>
                                        <span id="audio-label">सुनें</span>
                                        <span id="audio-time" class="text-[10px] text-white/85 font-mono">0:00</span>
                                    </button>

                                    <button type="button" id="audio-mute-btn" onclick="toggleAudioMute()" title="Mute / Unmute"
                                            class="w-9 h-9 rounded-full bg-white/95 hover:bg-white text-[#121212] shadow-xl flex items-center justify-center text-xs font-bold cursor-pointer transition">
                                        🔊
                                    </button>
                                </div>
                            @endif
                        </div>

                        @if($article->audio_stream_url)
                            <div class="bg-[#121212] text-white px-4 py-2 flex items-center gap-3">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-amber-400 shrink-0">Audio Report</span>
                                <input type="range" id="audio-seek-bar" min="0" max="100" value="0"
                                       class="flex-1 accent-[#ce0f2e] h-1.5 cursor-pointer">
                                <span id="audio-duration" class="text-[11px] text-white/70 font-mono shrink-0">0:00</span>
                            </div>
                            <audio id="article-audio-el" preload="metadata" src="{{ $article->audio_stream_url }}"></audio>
                        @endif

                        @if($article->image_caption)
                            <figcaption class="mt-2 text-xs text-[#666666] dark:text-slate-400 italic">{{ $article->image_caption }}</figcaption>
                        @endif
                    </figure>
                @endif

                <div class="article-body text-[17px] leading-8">
                    {!! $article->content !!}
                </div>

                <x-ad-slot :ad="$articleInlineAd ?? null" size="compact" hint="728×90 In-Article Ad" class="mt-8" />

                <!-- Reader Reactions (1 reaction per user per article) -->
                @php $userReaction = session("reacted_article_{$article->id}"); @endphp
                <div class="mt-8 p-5 border hairline-border bg-[#f7f7f7] dark:bg-[#191919] flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <span class="text-sm font-bold block">इस खबर पर आपकी प्रतिक्रिया:</span>
                        <span id="react-status-text" class="text-[11px] {{ $userReaction ? 'text-emerald-700 dark:text-emerald-400 font-semibold' : 'text-[#666666] dark:text-slate-400' }}">
                            {{ $userReaction ? '✓ आपकी प्रतिक्रिया दर्ज है (बदलने के लिए क्लिक करें)' : 'अपनी एक प्रतिक्रिया चुनें' }}
                        </span>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" data-react-btn="like" onclick="sendReaction('like')"
                                class="px-3.5 py-1.5 border text-xs font-bold cursor-pointer transition {{ $userReaction === 'like' ? 'border-[#ce0f2e] bg-red-50 text-[#ce0f2e] dark:bg-red-950/50' : 'hairline-border bg-white dark:bg-[#121212] hover:border-[#ce0f2e]' }}">
                            👍 काम की खबर (<span id="react-count-like">{{ $article->reactions_like }}</span>)
                        </button>
                        <button type="button" data-react-btn="love" onclick="sendReaction('love')"
                                class="px-3.5 py-1.5 border text-xs font-bold cursor-pointer transition {{ $userReaction === 'love' ? 'border-[#ce0f2e] bg-red-50 text-[#ce0f2e] dark:bg-red-950/50' : 'hairline-border bg-white dark:bg-[#121212] hover:border-[#ce0f2e]' }}">
                            ❤️ पसंद आई (<span id="react-count-love">{{ $article->reactions_love }}</span>)
                        </button>
                        <button type="button" data-react-btn="wow" onclick="sendReaction('wow')"
                                class="px-3.5 py-1.5 border text-xs font-bold cursor-pointer transition {{ $userReaction === 'wow' ? 'border-[#ce0f2e] bg-red-50 text-[#ce0f2e] dark:bg-red-950/50' : 'hairline-border bg-white dark:bg-[#121212] hover:border-[#ce0f2e]' }}">
                            😮 चौंकाने वाली (<span id="react-count-wow">{{ $article->reactions_wow }}</span>)
                        </button>
                    </div>
                </div>

                @if($article->tags->isNotEmpty())
                    <div class="mt-6 pt-4 border-t hairline-border flex flex-wrap items-center gap-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#666666]">Tags:</span>
                        @foreach($article->tags as $tag)
                            <a href="{{ route('portal.search', ['q' => $tag->name]) }}"
                               class="px-3 py-1 border hairline-border text-xs font-semibold hover:border-[#ce0f2e] hover:text-[#ce0f2e] transition">
                                #{{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                @endif

                <!-- Comments Section -->
                <div class="mt-10 pt-8 border-t hairline-border">
                    <h2 class="font-editorial text-2xl font-bold mb-4">पाठकों की राय ({{ $comments->count() }})</h2>
                    <form action="{{ route('portal.article.comment', $article) }}" method="POST" class="space-y-3 bg-[#f7f7f7] dark:bg-[#191919] p-5 border hairline-border mb-6">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <input type="text" name="author_name" required placeholder="आपका नाम *" class="border hairline-border bg-white dark:bg-[#121212] px-3.5 py-2.5 text-sm">
                            <input type="email" name="author_email" placeholder="ईमेल (वैकल्पिक)" class="border hairline-border bg-white dark:bg-[#121212] px-3.5 py-2.5 text-sm">
                        </div>
                        <textarea name="body" rows="3" required placeholder="अपनी टिप्पणी लिखें..." class="w-full border hairline-border bg-white dark:bg-[#121212] px-3.5 py-2.5 text-sm"></textarea>
                        <button type="submit" class="px-5 py-2.5 bg-[#ce0f2e] hover:bg-[#a50c25] text-white text-xs font-bold uppercase tracking-wider cursor-pointer">
                            टिप्पणी भेजें
                        </button>
                    </form>

                    <div class="divide-y hairline-border">
                        @foreach($comments as $comment)
                            <div class="py-4">
                                <div class="flex items-center justify-between text-xs mb-1">
                                    <strong class="text-sm">{{ $comment->author_name }}</strong>
                                    <span class="text-[#666666] dark:text-slate-400">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-sm text-[#121212]/80 dark:text-slate-300">{{ $comment->body }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <x-ad-slot :ad="$portalAds['article_below_comments'] ?? null" size="compact" hint="728×90 Below Comments Banner" class="mt-10" />
            </article>

            <!-- Right Sidebar -->
            <aside class="lg:col-span-4 space-y-8">
                @if($related->isNotEmpty())
                    <div class="border hairline-border p-5 bg-[#f7f7f7] dark:bg-[#191919]">
                        <div class="flex items-center gap-2 pb-3 mb-4 border-b hairline-border">
                            <span class="w-2 h-2 bg-[#ce0f2e]"></span>
                            <h2 class="text-xs font-bold uppercase tracking-widest">संबंधित खबरें • RELATED</h2>
                        </div>
                        <div class="divide-y hairline-border">
                            @foreach($related as $rel)
                                <div class="py-3.5 first:pt-0 last:pb-0 flex gap-3 group">
                                    <a href="{{ route('portal.article', $rel->slug) }}" class="shrink-0 w-24 aspect-video overflow-hidden bg-slate-200">
                                        <img src="{{ $rel->image_url }}" alt="{{ $rel->title }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition">
                                    </a>
                                    <div class="min-w-0 flex-1 flex flex-col justify-between">
                                        <a href="{{ route('portal.article', $rel->slug) }}" class="text-sm font-semibold group-hover:text-[#ce0f2e] leading-snug line-clamp-2">{{ $rel->title }}</a>
                                        <div class="flex items-center justify-between text-[11px] text-[#666666] dark:text-slate-400 mt-1">
                                            <span>{{ $rel->published_at?->diffForHumans() }}</span>
                                            <x-share-menu :url="route('portal.article', $rel->slug)" :title="$rel->title" />
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="border hairline-border p-5 bg-[#f7f7f7] dark:bg-[#191919]">
                    <div class="flex items-center gap-2 pb-3 mb-4 border-b hairline-border">
                        <span class="w-2 h-2 bg-[#ce0f2e]"></span>
                        <h2 class="text-xs font-bold uppercase tracking-widest">ट्रेंडिंग खबरें • TRENDING</h2>
                    </div>
                    <div class="divide-y hairline-border">
                        @foreach($trending as $index => $trend)
                            <div class="py-3 first:pt-0 last:pb-0 flex items-start gap-3 group">
                                <span class="font-editorial text-xl font-bold text-[#ce0f2e]">{{ $index + 1 }}</span>
                                <div class="min-w-0 flex-1">
                                    <a href="{{ route('portal.article', $trend->slug) }}" class="text-sm font-semibold group-hover:text-[#ce0f2e] leading-snug block">{{ $trend->title }}</a>
                                    <div class="flex items-center justify-between text-[11px] text-[#666666] dark:text-slate-400 mt-1">
                                        <span>{{ $trend->category->name }}</span>
                                        <x-share-menu :url="route('portal.article', $trend->slug)" :title="$trend->title" />
                                    </div>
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

    <script>
        window.addEventListener('scroll', () => {
            const bar = document.getElementById('reading-progress');
            if (!bar) return;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const pct = docHeight > 0 ? Math.min(100, (window.scrollY / docHeight) * 100) : 0;
            bar.style.width = pct + '%';
        });

        function copyArticleUrl(btn) {
            navigator.clipboard.writeText(window.location.href).then(() => {
                const orig = btn.textContent;
                btn.textContent = '✓ Link Copied!';
                setTimeout(() => { btn.textContent = orig; }, 1800);
            });
        }

        (function () {
            const audio = document.getElementById('article-audio-el');
            if (!audio) return;

            const playIcon = document.getElementById('audio-play-icon');
            const labelEl = document.getElementById('audio-label');
            const timeEl = document.getElementById('audio-time');
            const durEl = document.getElementById('audio-duration');
            const seekBar = document.getElementById('audio-seek-bar');
            const muteBtn = document.getElementById('audio-mute-btn');
            const eqBars = document.querySelectorAll('#audio-eq span');
            let eqTimer = null;

            const fmt = (s) => {
                if (!isFinite(s)) return '0:00';
                const mins = Math.floor(s / 60);
                const secs = Math.floor(s % 60);
                return mins + ':' + (secs < 10 ? '0' : '') + secs;
            };

            audio.addEventListener('loadedmetadata', () => {
                if (durEl) durEl.textContent = fmt(audio.duration);
            });

            audio.addEventListener('timeupdate', () => {
                if (timeEl) timeEl.textContent = fmt(audio.currentTime);
                if (seekBar && audio.duration) {
                    seekBar.value = (audio.currentTime / audio.duration) * 100;
                }
            });

            audio.addEventListener('ended', () => {
                playIcon.textContent = '▶';
                labelEl.textContent = 'सुनें';
                clearInterval(eqTimer);
            });

            if (seekBar) {
                seekBar.addEventListener('input', () => {
                    if (audio.duration) {
                        audio.currentTime = (seekBar.value / 100) * audio.duration;
                    }
                });
            }

            window.toggleArticleAudio = () => {
                if (audio.paused) {
                    audio.play();
                    playIcon.textContent = '⏸';
                    labelEl.textContent = 'रोकें';
                    eqTimer = setInterval(() => {
                        eqBars.forEach(b => { b.style.height = (4 + Math.floor(Math.random() * 10)) + 'px'; });
                    }, 180);
                } else {
                    audio.pause();
                    playIcon.textContent = '▶';
                    labelEl.textContent = 'सुनें';
                    clearInterval(eqTimer);
                }
            };

            window.toggleAudioMute = () => {
                audio.muted = !audio.muted;
                muteBtn.textContent = audio.muted ? '🔇' : '🔊';
            };
        })();

        function sendReaction(type) {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            fetch('{{ route('portal.article.react', $article) }}', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify({ type })
            })
            .then(res => res.json())
            .then(data => {
                if (!data) return;
                document.getElementById('react-count-like').textContent = data.reactions_like;
                document.getElementById('react-count-love').textContent = data.reactions_love;
                document.getElementById('react-count-wow').textContent = data.reactions_wow;

                document.querySelectorAll('[data-react-btn]').forEach(btn => {
                    const isSelected = btn.dataset.reactBtn === data.user_reaction;
                    btn.className = 'px-3.5 py-1.5 border text-xs font-bold cursor-pointer transition ' +
                        (isSelected
                            ? 'border-[#ce0f2e] bg-red-50 text-[#ce0f2e] dark:bg-red-950/50'
                            : 'hairline-border bg-white dark:bg-[#121212] hover:border-[#ce0f2e]');
                });

                const statusEl = document.getElementById('react-status-text');
                if (statusEl) {
                    if (data.user_reaction) {
                        statusEl.textContent = '✓ आपकी प्रतिक्रिया दर्ज है (बदलने के लिए क्लिक करें)';
                        statusEl.className = 'text-[11px] text-emerald-700 dark:text-emerald-400 font-semibold';
                    } else {
                        statusEl.textContent = 'अपनी एक प्रतिक्रिया चुनें';
                        statusEl.className = 'text-[11px] text-[#666666] dark:text-slate-400';
                    }
                }
            })
            .catch(() => {});
        }

        @if(! ($isPreview ?? false))
        (function () {
            const pingUrl = '{{ route('portal.article.read-ping', $article) }}';
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            let activeSeconds = 0;

            setInterval(() => {
                if (!document.hidden) {
                    activeSeconds += 15;
                    fetch(pingUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf
                        },
                        body: JSON.stringify({ seconds: 15 })
                    }).catch(() => {});
                }
            }, 15000);
        })();
        @endif
    </script>
@endsection
