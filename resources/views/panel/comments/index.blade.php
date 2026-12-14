@extends('layouts.panel')

@section('heading', 'Reader Comments Moderation')

@section('content')
    <x-panel-kpi-grid :cards="[
        ['label' => 'Total Comments', 'value' => $kpis['total'], 'hint' => 'All reader remarks', 'border' => 'border-t-[#121212]'],
        ['label' => 'Approved Live', 'value' => $kpis['approved'], 'hint' => 'Published below articles', 'border' => 'border-t-emerald-600', 'labelColor' => 'text-emerald-700', 'valueColor' => 'text-emerald-700'],
        ['label' => 'Pending Moderation', 'value' => $kpis['pending'], 'hint' => 'Awaiting approval', 'border' => 'border-t-amber-500', 'labelColor' => 'text-amber-700', 'valueColor' => 'text-amber-700'],
        ['label' => 'Today', 'value' => $kpis['today'], 'hint' => 'Submitted today', 'border' => 'border-t-[#ce0f2e]', 'labelColor' => 'text-[#ce0f2e]', 'valueColor' => 'text-[#ce0f2e]'],
    ]" />

    <form action="{{ route('panel.comments.index') }}" method="GET" class="bg-white border hairline-border p-4 mb-6 shadow-xs grid grid-cols-1 sm:grid-cols-12 gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search reader name or comment text..."
               class="sm:col-span-6 border hairline-border bg-[#f7f7f7] px-3.5 py-2 text-sm">
        <select name="status" class="sm:col-span-4 border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
            <option value="">All Comments</option>
            <option value="pending" @selected($status === 'pending')>Pending Moderation</option>
            <option value="approved" @selected($status === 'approved')>Approved</option>
        </select>
        <div class="sm:col-span-2 flex gap-2">
            <button type="submit" class="w-full py-2 bg-[#121212] hover:bg-[#ce0f2e] text-white text-xs font-bold uppercase cursor-pointer">Filter</button>
            @if($search !== '' || $status !== '')
                <a href="{{ route('panel.comments.index') }}" class="px-3 py-2 border hairline-border text-xs font-bold">✕</a>
            @endif
        </div>
    </form>

    <div class="bg-white border hairline-border shadow-xs divide-y hairline-border">
        @forelse($comments as $comment)
            <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50">
                <div>
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <strong class="text-sm text-[#121212]">{{ $comment->author_name }}</strong>
                        <span class="text-[#666666]">• {{ $comment->created_at->diffForHumans() }}</span>
                        @if($comment->article)
                            <a href="{{ route('panel.articles.preview', $comment->article) }}" target="_blank" class="text-[#ce0f2e] font-semibold hover:underline">
                                on "{{ \Illuminate\Support\Str::limit($comment->article->title, 50) }}" ↗
                            </a>
                        @endif
                    </div>
                    <p class="text-sm text-slate-700 mt-1.5">{{ $comment->body }}</p>
                </div>
                @php
                    $commentPayload = [
                        'author_name' => $comment->author_name,
                        'body' => $comment->body,
                        'update_url' => route('panel.comments.update', $comment),
                    ];
                @endphp
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button"
                            onclick='openCommentEdit(@json($commentPayload))'
                            class="px-2.5 py-1.5 border border-indigo-200 bg-indigo-50 text-indigo-700 text-xs font-bold cursor-pointer">
                        Edit
                    </button>
                    @if(! $comment->is_approved)
                        <form action="{{ route('panel.comments.approve', $comment) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-3 py-1.5 bg-emerald-600 text-white text-xs font-bold cursor-pointer">✓ Approve</button>
                        </form>
                    @else
                        <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold">Approved</span>
                    @endif
                    <form action="{{ route('panel.comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('Delete comment?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1.5 bg-rose-100 text-[#ce0f2e] text-xs font-bold cursor-pointer">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="p-10 text-center text-sm text-slate-500">No reader comments match your filter.</div>
        @endforelse
    </div>

    <div class="mt-5">
        {{ $comments->links() }}
    </div>

    <div id="comment-edit-modal" class="hidden fixed inset-0 z-50 bg-black/70 flex items-center justify-center p-4">
        <div class="bg-white border hairline-border max-w-md w-full shadow-2xl">
            <div class="px-5 py-4 bg-[#121212] text-white flex items-center justify-between">
                <h3 class="font-editorial text-lg font-bold">Edit Comment</h3>
                <button type="button" onclick="document.getElementById('comment-edit-modal').classList.add('hidden')" class="text-lg font-bold cursor-pointer">✕</button>
            </div>
            <form id="comment-edit-form" method="POST" class="p-6 space-y-3.5">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Author Name *</label>
                    <input type="text" name="author_name" id="cme-name" required class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Comment Body *</label>
                    <textarea name="body" id="cme-body" rows="3" required class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm"></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('comment-edit-modal').classList.add('hidden')" class="px-4 py-2 border hairline-border text-xs font-bold cursor-pointer">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-[#ce0f2e] text-white text-xs font-bold uppercase cursor-pointer">Save</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openCommentEdit(data) {
            document.getElementById('comment-edit-form').action = data.update_url;
            document.getElementById('cme-name').value = data.author_name;
            document.getElementById('cme-body').value = data.body;
            document.getElementById('comment-edit-modal').classList.remove('hidden');
        }
    </script>
@endsection
