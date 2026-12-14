@extends('layouts.panel')

@section('heading', 'Manage News Categories & Placement')

@section('content')
    <x-panel-kpi-grid :cards="[
        ['label' => 'Total Categories', 'value' => $kpis['total'], 'hint' => 'Configured sections', 'border' => 'border-t-[#121212]'],
        ['label' => 'In Header Nav', 'value' => $kpis['header'], 'hint' => 'Top crimson bar', 'border' => 'border-t-[#ce0f2e]', 'labelColor' => 'text-[#ce0f2e]', 'valueColor' => 'text-[#ce0f2e]'],
        ['label' => 'In Right Sidebar', 'value' => $kpis['sidebar'], 'hint' => 'Category More Topics', 'border' => 'border-t-indigo-600', 'labelColor' => 'text-indigo-700', 'valueColor' => 'text-indigo-700'],
        ['label' => 'Active Categories', 'value' => $kpis['active'], 'hint' => 'Visible on site', 'border' => 'border-t-emerald-600', 'labelColor' => 'text-emerald-700', 'valueColor' => 'text-emerald-700'],
    ]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-4 bg-white border hairline-border p-5 shadow-xs h-fit">
            <div class="flex items-center gap-2 pb-3 mb-3 border-b hairline-border">
                <span class="w-2 h-2 bg-[#ce0f2e]"></span>
                <h2 class="text-xs font-bold uppercase tracking-widest text-[#121212]">Add New Category</h2>
            </div>

            <form action="{{ route('panel.categories.store') }}" method="POST" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Display Name (Hindi/Local) *</label>
                    <input type="text" name="name" required placeholder="e.g. बिहार" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">English Slug Name *</label>
                    <input type="text" name="name_en" required placeholder="e.g. Bihar" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Description (optional)</label>
                    <input type="text" name="description" placeholder="Short category tagline" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Accent Color</label>
                        <input type="color" name="color" value="#ce0f2e" class="w-full h-9 border hairline-border">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Sort Order</label>
                        <input type="number" name="sort_order" value="0" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="space-y-2 pt-2 border-t hairline-border">
                    <label class="flex items-center gap-2 text-xs font-semibold text-[#121212]">
                        <input type="checkbox" name="is_featured_nav" value="1" checked class="accent-[#ce0f2e]">
                        <span>Show in Top Header Navigation</span>
                    </label>
                    <label class="flex items-center gap-2 text-xs font-semibold text-[#121212]">
                        <input type="checkbox" name="show_in_sidebar" value="1" class="accent-[#ce0f2e]">
                        <span>Show in Right Sidebar ("More Topics")</span>
                    </label>
                    <label class="flex items-center gap-2 text-xs font-semibold text-[#121212]">
                        <input type="checkbox" name="is_active" value="1" checked class="accent-[#ce0f2e]">
                        <span>Active on Website</span>
                    </label>
                </div>
                <button type="submit" class="w-full py-2.5 bg-[#ce0f2e] hover:bg-[#a50c25] text-white text-xs font-bold uppercase tracking-wider cursor-pointer">
                    Create Category
                </button>
            </form>
        </div>

        <div class="lg:col-span-8 space-y-4">
            <form action="{{ route('panel.categories.index') }}" method="GET" class="bg-white border hairline-border p-4 shadow-xs grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search category name or slug..."
                       class="sm:col-span-6 border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm focus:border-[#ce0f2e] focus:bg-white focus:outline-none">
                <select name="placement" class="sm:col-span-4 border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    <option value="">All Placements</option>
                    <option value="header" @selected(($filters['placement'] ?? '') === 'header')>In Header Nav</option>
                    <option value="sidebar" @selected(($filters['placement'] ?? '') === 'sidebar')>In Right Sidebar</option>
                    <option value="active" @selected(($filters['placement'] ?? '') === 'active')>Active Only</option>
                    <option value="hidden" @selected(($filters['placement'] ?? '') === 'hidden')>Hidden Only</option>
                </select>
                <div class="sm:col-span-2 flex gap-2">
                    <button type="submit" class="w-full py-2 bg-[#121212] hover:bg-[#ce0f2e] text-white text-xs font-bold uppercase cursor-pointer">Filter</button>
                    @if(array_filter($filters ?? []))
                        <a href="{{ route('panel.categories.index') }}" class="px-2.5 py-2 border hairline-border text-xs font-bold">✕</a>
                    @endif
                </div>
            </form>

            <div class="bg-white border hairline-border shadow-xs overflow-x-auto">
                <div class="px-4 py-2.5 border-b hairline-border text-xs text-[#666666] flex items-center justify-between">
                    <span>Showing <strong>{{ $categories->firstItem() ?? 0 }}</strong> to <strong>{{ $categories->lastItem() ?? 0 }}</strong> of <strong>{{ $categories->total() }}</strong> categories</span>
                    <span>Click badges to toggle Header / Sidebar</span>
                </div>
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#f7f7f7] border-b hairline-border text-[11px] uppercase tracking-wider text-[#666666]">
                        <tr>
                            <th class="px-4 py-3">Category</th>
                            <th class="px-4 py-3">Header Nav</th>
                            <th class="px-4 py-3">Right Sidebar</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Articles</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y hairline-border">
                        @forelse($categories as $category)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-3 h-3 rounded-full shrink-0" style="background-color: {{ $category->color }}"></span>
                                        <div>
                                            <p class="font-bold text-[#121212]">{{ $category->name }}</p>
                                            <p class="text-[11px] text-[#666666]">{{ $category->name_en }} • /category/{{ $category->slug }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <form action="{{ route('panel.categories.toggle', $category) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="field" value="is_featured_nav">
                                        <button type="submit"
                                                class="px-2.5 py-1 text-xs font-bold border cursor-pointer transition {{ $category->is_featured_nav ? 'bg-red-50 text-[#ce0f2e] border-red-200 hover:bg-red-100' : 'bg-slate-100 text-slate-500 border-slate-200 hover:bg-slate-200' }}">
                                            {{ $category->is_featured_nav ? '✓ In Header' : 'Not in Header' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-3">
                                    <form action="{{ route('panel.categories.toggle', $category) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="field" value="show_in_sidebar">
                                        <button type="submit"
                                                class="px-2.5 py-1 text-xs font-bold border cursor-pointer transition {{ $category->show_in_sidebar ? 'bg-indigo-50 text-indigo-700 border-indigo-200 hover:bg-indigo-100' : 'bg-slate-100 text-slate-500 border-slate-200 hover:bg-slate-200' }}">
                                            {{ $category->show_in_sidebar ? '✓ In Sidebar' : 'Not in Sidebar' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-3">
                                    <form action="{{ route('panel.categories.toggle', $category) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="field" value="is_active">
                                        <button type="submit"
                                                class="px-2.5 py-1 text-xs font-bold border cursor-pointer transition {{ $category->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-[#ce0f2e] border-rose-200' }}">
                                            {{ $category->is_active ? 'Active' : 'Hidden' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-3 text-xs font-bold text-[#121212]">{{ $category->articles_count }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                    @php
                                        $catPayload = [
                                            'name' => $category->name,
                                            'name_en' => $category->name_en,
                                            'description' => $category->description ?? '',
                                            'color' => $category->color,
                                            'sort_order' => $category->sort_order,
                                            'is_featured_nav' => $category->is_featured_nav,
                                            'show_in_sidebar' => $category->show_in_sidebar,
                                            'is_active' => $category->is_active,
                                            'update_url' => route('panel.categories.update', $category),
                                        ];
                                    @endphp
                                    <button type="button" onclick='openCatEdit(@json($catPayload))' class="text-xs font-bold text-indigo-700 hover:underline cursor-pointer">Edit</button>
                                    <a href="{{ route('portal.category', $category->slug) }}" target="_blank" class="text-xs font-bold text-[#121212] hover:text-[#ce0f2e]">View ↗</a>
                                    <form action="{{ route('panel.categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Delete category?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-bold text-[#ce0f2e] hover:underline cursor-pointer">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-slate-500">No categories match your filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>
                {{ $categories->links() }}
            </div>
        </div>
    </div>

    <!-- Edit Category Modal -->
    <div id="cat-edit-modal" class="hidden fixed inset-0 z-50 bg-black/70 flex items-center justify-center p-4">
        <div class="bg-white border hairline-border max-w-md w-full shadow-2xl">
            <div class="px-5 py-4 bg-[#121212] text-white flex items-center justify-between">
                <h3 class="font-editorial text-lg font-bold">Edit Category</h3>
                <button type="button" onclick="document.getElementById('cat-edit-modal').classList.add('hidden')" class="text-lg font-bold cursor-pointer">✕</button>
            </div>
            <form id="cat-edit-form" method="POST" class="p-6 space-y-3.5 text-sm">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Display Name *</label>
                    <input type="text" name="name" id="ce-name" required class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">English Name *</label>
                    <input type="text" name="name_en" id="ce-name-en" required class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Description</label>
                    <input type="text" name="description" id="ce-desc" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Color</label>
                        <input type="color" name="color" id="ce-color" class="w-full h-9 border hairline-border">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Sort Order</label>
                        <input type="number" name="sort_order" id="ce-order" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="space-y-1.5 pt-2 border-t hairline-border text-xs font-semibold">
                    <label class="flex items-center gap-2"><input type="checkbox" name="is_featured_nav" id="ce-header" value="1"> Show in Header Nav</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="show_in_sidebar" id="ce-sidebar" value="1"> Show in Right Sidebar</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="is_active" id="ce-active" value="1"> Active</label>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('cat-edit-modal').classList.add('hidden')" class="px-4 py-2 border hairline-border text-xs font-bold cursor-pointer">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-[#ce0f2e] text-white text-xs font-bold uppercase cursor-pointer">Save Category</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openCatEdit(cat) {
            document.getElementById('cat-edit-form').action = cat.update_url;
            document.getElementById('ce-name').value = cat.name;
            document.getElementById('ce-name-en').value = cat.name_en;
            document.getElementById('ce-desc').value = cat.description;
            document.getElementById('ce-color').value = cat.color;
            document.getElementById('ce-order').value = cat.sort_order;
            document.getElementById('ce-header').checked = !!cat.is_featured_nav;
            document.getElementById('ce-sidebar').checked = !!cat.show_in_sidebar;
            document.getElementById('ce-active').checked = !!cat.is_active;
            document.getElementById('cat-edit-modal').classList.remove('hidden');
        }
    </script>
@endsection
