@extends('layouts.panel')

@section('heading', 'Ad Spaces & Banner Management')

@section('content')
    <x-panel-kpi-grid :cards="[
        ['label' => 'Total Ad Banners', 'value' => $kpis['total'], 'hint' => 'All configured ads', 'border' => 'border-t-[#121212]'],
        ['label' => 'Active Live Ads', 'value' => $kpis['active'], 'hint' => 'Showing on portal', 'border' => 'border-t-emerald-600', 'labelColor' => 'text-emerald-700', 'valueColor' => 'text-emerald-700'],
        ['label' => 'Active Slots', 'value' => $kpis['slots'].' / '.count($slots), 'hint' => 'Placement coverage', 'border' => 'border-t-indigo-600', 'labelColor' => 'text-indigo-700', 'valueColor' => 'text-indigo-700'],
        ['label' => 'Paused Ads', 'value' => $kpis['paused'], 'hint' => 'Inactive banners', 'border' => 'border-t-amber-500', 'labelColor' => 'text-amber-700', 'valueColor' => 'text-amber-700'],
    ]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-4 bg-white border hairline-border p-5 shadow-xs h-fit">
            <div class="flex items-center gap-2 pb-3 mb-4 border-b hairline-border">
                <span class="w-2 h-2 bg-[#ce0f2e]"></span>
                <h2 class="text-xs font-bold uppercase tracking-widest text-[#121212]">Add New Ad Banner</h2>
            </div>

            <form action="{{ route('panel.ads.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5">
                @csrf
                <div>
                    <label for="ad-title" class="block text-xs font-bold text-[#666666] mb-1">Sponsor / Campaign Title *</label>
                    <input type="text" id="ad-title" name="title" value="{{ old('title') }}" required placeholder="e.g. Coaching Admission Banner"
                           class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>
                <div>
                    <label for="ad-slot" class="block text-xs font-bold text-[#666666] mb-1">Website Ad Slot *</label>
                    <select id="ad-slot" name="slot" required class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                        @foreach($slots as $slotKey => $slotLabel)
                            <option value="{{ $slotKey }}" @selected(old('slot') === $slotKey)>{{ $slotLabel }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-2">
                    <label for="ad-image-input" class="block text-xs font-bold text-[#666666]">Upload Banner Image</label>
                    <div id="ad-preview-box" class="hidden border hairline-border bg-[#f7f7f7] p-2 space-y-1.5">
                        <img id="ad-preview-img" src="" alt="Ad banner preview" class="w-full h-24 object-cover border hairline-border">
                        <div class="flex items-center justify-between gap-2">
                            <p id="ad-preview-status" role="status" aria-live="polite" class="hidden text-[11px] font-semibold px-2 py-0.5 border"></p>
                            <button type="button" id="ad-preview-clear" class="hidden px-2 py-0.5 border hairline-border bg-white text-[11px] font-bold text-[#ce0f2e] cursor-pointer">✕ Clear</button>
                        </div>
                    </div>
                    <input type="file" id="ad-image-input" name="image" accept="image/*"
                           data-media-preview
                           data-preview-box="#ad-preview-box"
                           data-preview-img="#ad-preview-img"
                           data-preview-status="#ad-preview-status"
                           data-preview-clear="#ad-preview-clear"
                           data-url-input="#ad-image-url"
                           data-max-mb="4"
                           class="text-xs w-full file:mr-2.5 file:px-3 file:py-1.5 file:border file:border-slate-300 file:bg-[#f7f7f7] file:text-xs file:font-bold file:cursor-pointer">
                    @error('image') <p class="text-xs text-[#ce0f2e] font-semibold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="ad-image-url" class="block text-xs font-bold text-[#666666] mb-1">Or Banner Image URL</label>
                    <input type="url" id="ad-image-url" name="image_url" value="{{ old('image_url') }}" placeholder="https://..."
                           class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>

                <div>
                    <label for="ad-target-url" class="block text-xs font-bold text-[#666666] mb-1">Click Destination URL</label>
                    <input type="url" id="ad-target-url" name="target_url" value="{{ old('target_url') }}" placeholder="https://..."
                           class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>

                <button type="submit" class="w-full py-2.5 bg-[#ce0f2e] hover:bg-[#a50c25] text-white text-xs font-bold uppercase tracking-wider cursor-pointer transition">
                    Save &amp; Activate Banner
                </button>
            </form>
        </div>

        <div class="lg:col-span-8 space-y-4">
            <form action="{{ route('panel.ads.index') }}" method="GET" class="bg-white border hairline-border p-4 shadow-xs flex flex-wrap gap-3">
                <select name="slot" class="flex-1 border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    <option value="">All Website Ad Slots ({{ count($slots) }} Placements)</option>
                    @foreach($slots as $slotKey => $slotLabel)
                        <option value="{{ $slotKey }}" @selected($slotFilter === $slotKey)>{{ $slotLabel }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-5 py-2 bg-[#121212] text-white text-xs font-bold uppercase cursor-pointer">Filter</button>
                @if($slotFilter !== '')
                    <a href="{{ route('panel.ads.index') }}" class="px-3 py-2 border hairline-border text-xs font-bold">✕</a>
                @endif
            </form>

            <div class="bg-white border hairline-border shadow-xs overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#f7f7f7] border-b hairline-border text-[11px] uppercase tracking-wider text-[#666666]">
                        <tr>
                            <th class="px-4 py-3">Banner &amp; Title</th>
                            <th class="px-4 py-3">Placement Slot</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y hairline-border">
                        @forelse($ads as $ad)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ \App\Services\MediaStorageService::url($ad->image_url) }}" alt="{{ $ad->title }}" class="w-20 h-12 object-cover border hairline-border shrink-0">
                                        <div class="min-w-0">
                                            <p class="font-bold text-[#121212] truncate">{{ $ad->title }}</p>
                                            @if($ad->target_url)
                                                <a href="{{ $ad->target_url }}" target="_blank" rel="noopener" class="text-xs text-indigo-700 hover:underline truncate block max-w-xs">{{ $ad->target_url }}</a>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-xs font-semibold text-[#121212]">
                                    {{ $slots[$ad->slot] ?? $ad->slot }}
                                </td>
                                <td class="px-4 py-3">
                                    <form action="{{ route('panel.ads.toggle', $ad) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-2.5 py-1 border text-xs font-bold cursor-pointer {{ $ad->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600' }}">
                                            {{ $ad->is_active ? 'Active' : 'Paused' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <form action="{{ route('panel.ads.destroy', $ad) }}" method="POST" class="inline" onsubmit="return confirm('Delete this ad banner?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-bold text-[#ce0f2e] hover:underline cursor-pointer">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">No ad banners configured yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $ads->links() }}
        </div>
    </div>
@endsection
