@extends('layouts.panel')

@section('heading', 'Web Stories')

@section('content')
    <x-panel-kpi-grid :cards="[
        ['label' => 'Total Web Stories', 'value' => $kpis['total'], 'hint' => 'All visual stories', 'border' => 'border-t-[#121212]'],
        ['label' => 'Active Stories', 'value' => $kpis['active'], 'hint' => 'Shown on portal', 'border' => 'border-t-emerald-600', 'labelColor' => 'text-emerald-700', 'valueColor' => 'text-emerald-700'],
        ['label' => 'Hidden Stories', 'value' => $kpis['hidden'], 'hint' => 'Draft / paused', 'border' => 'border-t-amber-500', 'labelColor' => 'text-amber-700', 'valueColor' => 'text-amber-700'],
        ['label' => 'Story Views', 'value' => $kpis['views'], 'hint' => 'Total impressions', 'border' => 'border-t-[#ce0f2e]', 'labelColor' => 'text-[#ce0f2e]', 'valueColor' => 'text-[#ce0f2e]'],
    ]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-4 bg-white border hairline-border p-5 shadow-xs h-fit">
            <div class="flex items-center gap-2 pb-3 mb-4 border-b hairline-border">
                <span class="w-2 h-2 bg-amber-500"></span>
                <h2 class="text-xs font-bold uppercase tracking-widest text-[#121212]">Add Visual Web Story</h2>
            </div>

            <form action="{{ route('panel.web-stories.store') }}" method="POST" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Story Title *</label>
                    <input type="text" name="title" required placeholder="Enter headline..." class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Category Tag *</label>
                        <input type="text" name="category_label" value="बिहार" required class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label for="ws-create-cover-url" class="block text-xs font-bold text-[#666666] mb-1">Cover Image URL *</label>
                        <input type="url" id="ws-create-cover-url" name="cover_image" required placeholder="https://..."
                               data-url-preview
                               data-preview-box="#ws-create-box"
                               data-preview-img="#ws-create-preview"
                               data-preview-status="#ws-create-status"
                               class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    </div>
                </div>
                <div id="ws-create-box" class="hidden border hairline-border bg-[#f7f7f7] p-2 flex items-center gap-3">
                    <img id="ws-create-preview" src="" alt="Web story cover preview" class="w-12 h-16 object-cover border hairline-border shrink-0">
                    <p id="ws-create-status" role="status" aria-live="polite" class="hidden text-[11px] font-semibold px-2 py-0.5 border"></p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Slide Heading *</label>
                    <input type="text" name="slide_heading" required placeholder="Slide bold title..." class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Slide Caption *</label>
                    <textarea name="slide_caption" rows="3" required placeholder="Short visual caption..." class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm"></textarea>
                </div>
                <button type="submit" class="w-full py-2.5 bg-[#ce0f2e] hover:bg-[#a50c25] text-white text-xs font-bold uppercase tracking-wider cursor-pointer">
                    Publish Web Story
                </button>
            </form>
        </div>

        <div class="lg:col-span-8 space-y-4">
            <form action="{{ route('panel.web-stories.index') }}" method="GET" class="bg-white border hairline-border p-4 shadow-xs flex gap-3">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search web story title or category..."
                       class="flex-1 border hairline-border bg-[#f7f7f7] px-3.5 py-2 text-sm">
                <button type="submit" class="px-5 py-2 bg-[#121212] text-white text-xs font-bold uppercase cursor-pointer">Search</button>
                @if($search !== '')
                    <a href="{{ route('panel.web-stories.index') }}" class="px-3 py-2 border hairline-border text-xs font-bold">✕</a>
                @endif
            </form>

            <div class="bg-white border hairline-border shadow-xs overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#f7f7f7] border-b hairline-border text-[11px] uppercase tracking-wider text-[#666666]">
                        <tr>
                            <th class="px-4 py-3">Story</th>
                            <th class="px-4 py-3">Category</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y hairline-border">
                        @forelse($webStories as $story)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $story->cover_image }}" alt="{{ $story->title }}" class="w-10 h-14 object-cover border hairline-border shrink-0">
                                        <div>
                                            <p class="font-bold text-[#121212] line-clamp-1">{{ $story->title }}</p>
                                            <p class="text-xs text-[#666666]">By {{ $story->author->name ?? 'Admin' }} • {{ $story->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-xs font-bold text-[#ce0f2e]">{{ $story->category_label }}</td>
                                <td class="px-4 py-3">
                                    <form action="{{ route('panel.web-stories.toggle', $story) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-2.5 py-1 border text-xs font-bold cursor-pointer {{ $story->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-500' }}">
                                            {{ $story->is_active ? 'Active' : 'Hidden' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                    @php
                                        $wsFirst = is_array($story->slides) && count($story->slides) > 0 ? $story->slides[0] : [];
                                        $wsPayload = [
                                            'title' => $story->title,
                                            'category_label' => $story->category_label,
                                            'cover_image' => $story->cover_image,
                                            'slide_heading' => $wsFirst['heading'] ?? $story->title,
                                            'slide_caption' => $wsFirst['caption'] ?? '',
                                            'update_url' => route('panel.web-stories.update', $story),
                                        ];
                                    @endphp
                                    <button type="button" onclick='previewAdminStory(@json($story->title), @json($story->slides))'
                                            class="text-xs font-bold text-[#121212] hover:text-[#ce0f2e] cursor-pointer">Preview ↗</button>
                                    <button type="button" onclick='openStoryEdit(@json($wsPayload))'
                                            class="text-xs font-bold text-indigo-700 hover:underline cursor-pointer">Edit</button>
                                    <form action="{{ route('panel.web-stories.destroy', $story) }}" method="POST" class="inline" onsubmit="return confirm('Delete this story?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-bold text-[#ce0f2e] hover:underline cursor-pointer">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">No web stories found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $webStories->links() }}
        </div>
    </div>

    <!-- Admin Web Story Preview Modal -->
    <div id="admin-ws-modal" class="hidden fixed inset-0 z-50 bg-black/85 flex items-center justify-center p-4">
        <div class="relative w-full max-w-sm bg-[#121212] border border-white/20 overflow-hidden shadow-2xl">
            <button type="button" onclick="document.getElementById('admin-ws-modal').classList.add('hidden')"
                    class="absolute top-3 right-3 z-20 w-8 h-8 rounded-full bg-black/70 text-white font-bold cursor-pointer">✕</button>
            <img id="admin-ws-img" src="" alt="Story" class="w-full h-[500px] object-cover">
            <div class="absolute inset-0 bg-linear-to-t from-black via-black/25 to-transparent pointer-events-none"></div>
            <div class="absolute bottom-0 inset-x-0 p-5 text-white">
                <p id="admin-ws-title" class="font-editorial text-lg font-bold"></p>
                <p id="admin-ws-cap" class="text-xs text-slate-300 mt-2"></p>
            </div>
        </div>
    </div>

    <!-- Edit Story Modal -->
    <div id="admin-ws-edit-modal" class="hidden fixed inset-0 z-50 bg-black/70 flex items-center justify-center p-4">
        <div class="bg-white border hairline-border max-w-md w-full shadow-2xl">
            <div class="px-5 py-4 bg-[#121212] text-white flex items-center justify-between">
                <h3 class="font-editorial text-lg font-bold">Edit Web Story</h3>
                <button type="button" onclick="document.getElementById('admin-ws-edit-modal').classList.add('hidden')" class="text-lg font-bold cursor-pointer">✕</button>
            </div>
            <form id="ws-edit-form" method="POST" class="p-6 space-y-3 text-sm">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Story Title *</label>
                    <input type="text" name="title" id="wse-title" required class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Category *</label>
                        <input type="text" name="category_label" id="wse-cat" required class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label for="wse-img" class="block text-xs font-bold text-[#666666] mb-1">Cover Image URL *</label>
                        <input type="url" name="cover_image" id="wse-img" required
                               data-url-preview
                               data-preview-box="#ws-edit-box"
                               data-preview-img="#ws-edit-preview"
                               data-preview-status="#ws-edit-status"
                               class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    </div>
                </div>
                <div id="ws-edit-box" class="hidden border hairline-border bg-[#f7f7f7] p-2 flex items-center gap-3">
                    <img id="ws-edit-preview" src="" alt="Cover preview" class="w-12 h-16 object-cover border hairline-border shrink-0">
                    <p id="ws-edit-status" role="status" aria-live="polite" class="hidden text-[11px] font-semibold px-2 py-0.5 border"></p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Slide Heading *</label>
                    <input type="text" name="slide_heading" id="wse-head" required class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Slide Caption *</label>
                    <textarea name="slide_caption" id="wse-cap" rows="3" required class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('admin-ws-edit-modal').classList.add('hidden')" class="px-4 py-2 border hairline-border text-xs font-bold cursor-pointer">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-[#ce0f2e] text-white text-xs font-bold uppercase cursor-pointer">Save Story</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function previewAdminStory(title, slides) {
            const first = Array.isArray(slides) && slides.length > 0 ? slides[0] : {};
            document.getElementById('admin-ws-img').src = first.image || '';
            document.getElementById('admin-ws-title').textContent = first.heading || title;
            document.getElementById('admin-ws-cap').textContent = first.caption || '';
            document.getElementById('admin-ws-modal').classList.remove('hidden');
        }

        function openStoryEdit(data) {
            document.getElementById('ws-edit-form').action = data.update_url;
            document.getElementById('wse-title').value = data.title;
            document.getElementById('wse-cat').value = data.category_label;
            const wseImg = document.getElementById('wse-img');
            wseImg.value = data.cover_image;
            wseImg.dispatchEvent(new Event('change'));
            document.getElementById('wse-head').value = data.slide_heading;
            document.getElementById('wse-cap').value = data.slide_caption;
            document.getElementById('admin-ws-edit-modal').classList.remove('hidden');
        }
    </script>
@endsection
