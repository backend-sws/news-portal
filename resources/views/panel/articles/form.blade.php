@extends('layouts.panel')

@section('heading', $article->exists ? 'Edit News Article' : 'Write News Article')

@push('styles')
<style>
    .ck-editor__editable_inline {
        min-height: 360px;
        font-family: 'Noto Sans Devanagari', 'Plus Jakarta Sans', sans-serif;
        font-size: 16px;
        line-height: 1.75;
    }
</style>
@endpush

@section('content')
    @if($article->exists && $article->rejection_reason)
        <div class="mb-6 rounded-xl bg-rose-50 border border-rose-300 p-4 text-sm text-rose-900">
            <p class="font-extrabold">Admin / Editor Revision Note:</p>
            <p class="mt-1">{{ $article->rejection_reason }}</p>
        </div>
    @endif

    <form action="{{ $article->exists ? route('panel.articles.update', $article) : route('panel.articles.store') }}"
          method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        @csrf
        @if($article->exists) @method('PUT') @endif

        <div class="lg:col-span-8 bg-white rounded-xl border border-slate-200 p-5 sm:p-6 shadow-sm space-y-5">
            <!-- Hinglish to Hindi Live Typing Bar -->
            <div class="bg-[#f7f7f7] border hairline-border p-3 flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2.5">
                    <button type="button" id="hindi-typing-toggle" data-enabled="1"
                            class="inline-flex items-center gap-2 px-3 py-1.5 text-xs font-bold border border-emerald-600 bg-emerald-50 text-emerald-800 cursor-pointer transition">
                        <span>अ/A हिंदी टाइपिंग (Hinglish → हिंदी):</span>
                        <span data-state class="font-extrabold">ON</span>
                    </button>
                    <span class="text-[11px] text-[#666666]">
                        English me type karke <strong>Space</strong> dabayein (jaise: <code>patna me aaj</code> → <code>पटना में आज</code>) • Toggle: <code>Ctrl+M</code>
                    </span>
                </div>
                <div id="hindi-suggestions-bar" class="hidden w-full pt-2 border-t hairline-border flex flex-wrap items-center gap-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#666666]">Suggestions:</span>
                    <div id="hindi-suggestions-list" class="flex flex-wrap items-center gap-1.5"></div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Headline (शीर्षक) *</label>
                <input type="text" name="title" id="article-title-input" value="{{ old('title', $article->title) }}" required
                       data-hindi-translit
                       placeholder="प्रमुख और स्पष्ट समाचार शीर्षक लिखें..."
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-base font-semibold focus:border-[#C8102E] focus:outline-none">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label for="article-slug-input" class="block text-sm font-bold text-slate-700">
                        Custom URL Slug (खुद का URL लिखें — Optional)
                    </label>
                    <button type="button" onclick="formatArticleSlug()"
                            class="text-[11px] font-bold text-[#ce0f2e] hover:underline cursor-pointer">
                        Format URL Slug
                    </button>
                </div>
                <div class="flex items-stretch rounded-lg border border-slate-300 overflow-hidden focus-within:border-[#C8102E]">
                    <span class="bg-slate-100 border-r border-slate-300 px-3 py-2 text-xs font-semibold text-slate-500 flex items-center shrink-0">
                        {{ rtrim(url('/news'), '/') }}/
                    </span>
                    <input type="text" name="slug" id="article-slug-input" value="{{ old('slug', $article->slug) }}"
                           placeholder="patna-metro-tunnel-update (khali chhorne par auto banega)"
                           onblur="formatArticleSlug()"
                           class="w-full px-3 py-2 text-sm font-mono text-slate-800 bg-white focus:outline-none">
                </div>
                <p class="text-[11px] text-slate-500 mt-1">
                    English me chhota aur clean URL likhein (jaise: <code>patna-metro-update</code>). Khali chhorne par headline se automatic banega.
                </p>
                @error('slug') <p class="text-xs text-[#ce0f2e] font-semibold mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Short Summary / Excerpt (संक्षिप्त विवरण)</label>
                <textarea name="excerpt" rows="2" placeholder="2-3 पंक्तियों में खबर का सारांश..."
                          data-hindi-translit
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#C8102E] focus:outline-none">{{ old('excerpt', $article->excerpt) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Full News Content (CKEditor 5) *</label>
                <textarea id="news-editor" name="content">{{ old('content', $article->content) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">SEO Meta Title</label>
                    <input type="text" name="meta_title" value="{{ old('meta_title', $article->meta_title) }}"
                           placeholder="Search engine title..."
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Tags (comma separated)</label>
                    <input type="text" name="tags" value="{{ old('tags', $article->tags->pluck('name')->implode(', ')) }}" placeholder="बिहार, पटना, राजनीति"
                           data-hindi-translit
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label class="block text-sm font-bold text-slate-700">SEO Meta Description</label>
                    <span id="meta-desc-count" class="text-[11px] font-semibold text-slate-400">0 / 160 chars</span>
                </div>
                <textarea name="meta_description" id="meta-desc-input" rows="2" maxlength="500"
                          placeholder="Google सर्च में दिखने वाला संक्षिप्त विवरण (150-160 अक्षर आदर्श)..."
                          oninput="document.getElementById('meta-desc-count').textContent = this.value.length + ' / 160 chars'"
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#C8102E] focus:outline-none">{{ old('meta_description', $article->meta_description) }}</textarea>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-5">
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-4">
                <h2 class="font-extrabold text-slate-900 border-b border-slate-100 pb-2">Publishing &amp; Category</h2>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Category *</label>
                    <select name="category_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected((int) old('category_id', $article->category_id) === $cat->id)>
                                {{ $cat->name }} ({{ $cat->name_en }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">District (ज़िला)</label>
                    <select name="district" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <x-district-options :selected="old('district', $article->district)" placeholder="General / State-wide" />
                    </select>
                </div>

                @if(auth()->user()->canPublishDirectly())
                    <div class="space-y-2 pt-2 border-t border-slate-100 text-sm">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="is_lead" value="1" @checked(old('is_lead', $article->is_lead)) class="rounded text-[#C8102E]">
                            <span>Set as Lead Story (Main Hero)</span>
                        </label>
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $article->is_featured)) class="rounded text-[#C8102E]">
                            <span>Featured Top Story</span>
                        </label>
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="is_breaking" value="1" @checked(old('is_breaking', $article->is_breaking)) class="rounded text-[#C8102E]">
                            <span>Show in Breaking Ticker</span>
                        </label>
                    </div>
                @endif

                <div class="pt-3 border-t border-slate-100 flex flex-col gap-2">
                    @if(auth()->user()->canPublishDirectly())
                        <button type="submit" name="action" value="publish" class="w-full py-2.5 rounded-lg bg-[#C8102E] text-white text-sm font-bold hover:bg-red-700 cursor-pointer">
                            Approve &amp; Publish Now
                        </button>
                    @else
                        <button type="submit" name="action" value="pending_review" class="w-full py-2.5 rounded-lg bg-amber-500 text-slate-950 text-sm font-bold hover:bg-amber-400 cursor-pointer">
                            Submit for Admin Approval
                        </button>
                    @endif
                    <button type="submit" name="action" value="draft" class="w-full py-2 rounded-lg bg-slate-200 text-slate-800 text-sm font-semibold hover:bg-slate-300 cursor-pointer">
                        Save as Draft
                    </button>
                </div>
            </div>

            <div class="bg-white border hairline-border p-5 shadow-xs space-y-3">
                <div class="flex items-center justify-between border-b hairline-border pb-2">
                    <h2 class="font-extrabold text-[#121212] text-sm">Media, Audio &amp; Video</h2>
                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-slate-100 text-slate-600">
                        Disk: {{ \App\Services\MediaStorageService::disk() }}
                    </span>
                </div>
                @php
                    $hasArticleThumb = $article->exists && ! empty($article->featured_image);
                    $initialThumbUrl = $hasArticleThumb ? $article->image_url : '';
                @endphp
                <div class="space-y-2">
                    <label for="article-thumb-input" class="block text-xs font-bold text-[#666666]">Upload Featured Thumbnail</label>
                    <div id="article-thumb-box" class="{{ $hasArticleThumb ? '' : 'hidden' }} border hairline-border bg-[#f7f7f7] p-2 space-y-1.5">
                        <div class="aspect-video w-full overflow-hidden bg-slate-100">
                            <img id="article-thumb-preview" src="{{ $initialThumbUrl }}" alt="Thumbnail preview" class="w-full h-full object-cover">
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <p id="article-thumb-status" role="status" aria-live="polite"
                               class="{{ $hasArticleThumb ? '' : 'hidden' }} text-[11px] font-semibold px-2 py-0.5 border {{ $hasArticleThumb ? 'text-emerald-700 bg-emerald-50 border-emerald-200' : '' }}">
                                @if($hasArticleThumb) ✓ Current thumbnail loaded @endif
                            </p>
                            <button type="button" id="article-thumb-clear" class="hidden px-2 py-0.5 border hairline-border bg-white text-[11px] font-bold text-[#ce0f2e] hover:bg-rose-50 cursor-pointer shrink-0">
                                ✕ Clear
                            </button>
                        </div>
                    </div>
                    <input type="file" id="article-thumb-input" name="featured_image" accept="image/*"
                           data-media-preview
                           data-preview-box="#article-thumb-box"
                           data-preview-img="#article-thumb-preview"
                           data-preview-status="#article-thumb-status"
                           data-preview-clear="#article-thumb-clear"
                           data-url-input="#article-thumb-url-input"
                           data-max-mb="4"
                           aria-describedby="article-thumb-help"
                           class="text-xs w-full file:mr-2.5 file:px-3 file:py-1.5 file:border file:border-slate-300 file:bg-[#f7f7f7] file:text-xs file:font-bold file:text-[#121212] hover:file:border-[#ce0f2e] file:cursor-pointer">
                    <p id="article-thumb-help" class="text-[11px] text-[#666666]">JPG, PNG or WEBP up to 4MB — instant preview appears above.</p>
                    @error('featured_image') <p class="text-xs text-[#ce0f2e] font-semibold">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="article-thumb-url-input" class="block text-xs font-bold text-[#666666] mb-1">Or Thumbnail Image URL</label>
                    <input type="url" id="article-thumb-url-input" name="featured_image_url" value="{{ old('featured_image_url', str_starts_with((string) $article->featured_image, 'http') ? $article->featured_image : '') }}"
                           placeholder="https://..." class="w-full border hairline-border bg-[#f7f7f7] px-3 py-1.5 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Image Caption</label>
                    <input type="text" name="image_caption" value="{{ old('image_caption', $article->image_caption) }}" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-1.5 text-xs">
                </div>

                <div class="pt-3 border-t hairline-border space-y-2.5">
                    <p class="text-xs font-bold text-[#ce0f2e] uppercase tracking-wider">Audio Report (Thumbnail Overlay)</p>
                    <div id="article-audio-box" class="{{ $article->audio_stream_url ? '' : 'hidden' }} bg-[#f7f7f7] border hairline-border p-2 space-y-1.5">
                        <audio id="article-audio-preview" controls class="w-full h-8" src="{{ $article->audio_stream_url ?? '' }}"></audio>
                        <div class="flex items-center justify-between gap-2">
                            <p id="article-audio-status" role="status" aria-live="polite"
                               class="{{ $article->audio_stream_url ? '' : 'hidden' }} text-[11px] font-semibold px-2 py-0.5 border {{ $article->audio_stream_url ? 'text-emerald-700 bg-emerald-50 border-emerald-200' : '' }}">
                                @if($article->audio_stream_url) ✓ Existing audio attached @endif
                            </p>
                            <button type="button" id="article-audio-clear" class="hidden px-2 py-0.5 border hairline-border bg-white text-[11px] font-bold text-[#ce0f2e] cursor-pointer shrink-0">
                                ✕ Clear
                            </button>
                        </div>
                        @if($article->audio_stream_url)
                            <label class="flex items-center gap-1.5 text-[11px] font-semibold text-[#ce0f2e]">
                                <input type="checkbox" name="remove_audio" value="1"> Remove existing audio
                            </label>
                        @endif
                    </div>
                    <div>
                        <label for="article-audio-input" class="block text-xs font-bold text-[#666666] mb-1">Upload Audio (MP3, WAV, M4A)</label>
                        <input type="file" id="article-audio-input" name="audio_file" accept="audio/*"
                               data-media-preview
                               data-preview-box="#article-audio-box"
                               data-preview-audio="#article-audio-preview"
                               data-preview-status="#article-audio-status"
                               data-preview-clear="#article-audio-clear"
                               data-url-input="#article-audio-url-input"
                               data-max-mb="20"
                               class="text-xs w-full file:mr-2.5 file:px-3 file:py-1.5 file:border file:border-slate-300 file:bg-[#f7f7f7] file:text-xs file:font-bold file:text-[#121212] hover:file:border-[#ce0f2e] file:cursor-pointer">
                        @error('audio_file') <p class="text-xs text-[#ce0f2e] font-semibold mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="article-audio-url-input" class="block text-xs font-bold text-[#666666] mb-1">Or Audio URL</label>
                        <input type="url" id="article-audio-url-input" name="audio_url" value="{{ old('audio_url', str_starts_with((string) $article->audio_url, 'http') ? $article->audio_url : '') }}"
                               placeholder="https://.../report.mp3" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-1.5 text-xs">
                    </div>
                </div>

                <div class="pt-3 border-t hairline-border">
                    <label class="block text-xs font-bold text-[#666666] mb-1">Video URL (YouTube / MP4 — optional)</label>
                    <input type="url" name="video_url" value="{{ old('video_url', $article->video_url) }}" placeholder="https://youtube.com/..." class="w-full border hairline-border bg-[#f7f7f7] px-3 py-1.5 text-xs">
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
    class LaravelUploadAdapter {
        constructor(loader) {
            this.loader = loader;
        }
        upload() {
            return this.loader.file.then(file => new Promise((resolve, reject) => {
                const data = new FormData();
                data.append('upload', file);
                fetch('{{ route('panel.editor.upload') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: data
                })
                .then(res => res.json())
                .then(result => {
                    if (result.url) {
                        resolve({ default: result.url });
                    } else {
                        reject('Image upload failed.');
                    }
                })
                .catch(err => reject(err));
            }));
        }
        abort() {}
    }

    function LaravelUploadAdapterPlugin(editor) {
        editor.plugins.get('FileRepository').createUploadAdapter = (loader) => new LaravelUploadAdapter(loader);
    }

    ClassicEditor.create(document.querySelector('#news-editor'), {
        extraPlugins: [LaravelUploadAdapterPlugin],
        toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', '|', 'uploadImage', 'insertTable', '|', 'undo', 'redo']
    }).then(editor => {
        window.__ckEditorInstance = editor;
        if (window.attachCkEditorHindiTyping) {
            window.attachCkEditorHindiTyping(editor);
        }
    }).catch(error => console.error(error));

    function formatArticleSlug() {
        const slugInput = document.getElementById('article-slug-input');
        if (!slugInput) return;
        const cleaned = slugInput.value
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/[\s_-]+/g, '-')
            .replace(/^-+|-+$/g, '');
        if (slugInput.value.trim() !== '') {
            slugInput.value = cleaned;
        }
    }
</script>
@endpush
