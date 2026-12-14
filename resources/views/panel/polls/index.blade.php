@extends('layouts.panel')

@section('heading', 'Opinion Polls (आज का सवाल)')

@section('content')
    <x-panel-kpi-grid :cards="[
        ['label' => 'Total Polls', 'value' => $kpis['total'], 'hint' => 'Created polls', 'border' => 'border-t-[#121212]'],
        ['label' => 'Active Poll', 'value' => $kpis['active'], 'hint' => 'Live on homepage', 'border' => 'border-t-emerald-600', 'labelColor' => 'text-emerald-700', 'valueColor' => 'text-emerald-700'],
        ['label' => 'Total Votes Cast', 'value' => $kpis['votes'], 'hint' => 'All reader votes', 'border' => 'border-t-[#ce0f2e]', 'labelColor' => 'text-[#ce0f2e]', 'valueColor' => 'text-[#ce0f2e]'],
        ['label' => 'Avg Votes / Poll', 'value' => $kpis['avg'], 'hint' => 'Engagement average', 'border' => 'border-t-indigo-600', 'labelColor' => 'text-indigo-700', 'valueColor' => 'text-indigo-700'],
    ]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-4 bg-white border hairline-border p-5 shadow-xs h-fit">
            <div class="flex items-center gap-2 pb-3 mb-4 border-b hairline-border">
                <span class="w-2 h-2 bg-[#ce0f2e]"></span>
                <h2 class="text-xs font-bold uppercase tracking-widest text-[#121212]">Create Opinion Poll</h2>
            </div>

            <form action="{{ route('panel.polls.store') }}" method="POST" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Poll Question *</label>
                    <input type="text" name="question" required placeholder="पोल का सवाल लिखें..." class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Options (one per line) *</label>
                    <textarea name="options" rows="4" required placeholder="हाँ, बिल्कुल&#10;नहीं&#10;कह नहीं सकते" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm"></textarea>
                </div>
                <button type="submit" class="w-full py-2.5 bg-[#121212] hover:bg-[#ce0f2e] text-white text-xs font-bold uppercase tracking-wider cursor-pointer">
                    Publish &amp; Activate Poll
                </button>
            </form>
        </div>

        <div class="lg:col-span-8 space-y-4">
            @forelse($polls as $poll)
                @php
                    $total = max(1, $poll->totalVotes());
                    $pollPayload = [
                        'question' => $poll->question,
                        'is_active' => $poll->is_active,
                        'options' => $poll->options->map(fn ($o) => [
                            'id' => $o->id,
                            'label' => $o->label,
                            'votes_count' => $o->votes_count,
                        ])->values()->all(),
                        'update_url' => route('panel.polls.update', $poll),
                    ];
                @endphp
                <div class="bg-white border hairline-border p-5 shadow-xs">
                    <div class="flex flex-wrap items-start justify-between gap-3 pb-3 mb-4 border-b hairline-border">
                        <div>
                            <span class="inline-block text-[10px] font-bold uppercase px-2 py-0.5 border mb-1.5 {{ $poll->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                {{ $poll->is_active ? 'Active on Homepage' : 'Inactive / Hidden' }}
                            </span>
                            <h3 class="text-base font-bold text-[#121212]">{{ $poll->question }}</h3>
                            <p class="text-xs text-[#666666] mt-0.5">{{ $poll->totalVotes() }} total votes</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button" onclick='openPollEdit(@json($pollPayload))'
                                    class="px-3 py-1.5 border border-indigo-200 bg-indigo-50 text-indigo-700 text-xs font-bold hover:bg-indigo-100 cursor-pointer">
                                Edit Poll &amp; Options
                            </button>

                            <form action="{{ route('panel.polls.toggle', $poll) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="px-3 py-1.5 text-xs font-bold cursor-pointer border {{ $poll->is_active ? 'bg-amber-50 text-amber-800 border-amber-300 hover:bg-amber-100' : 'bg-emerald-600 text-white border-emerald-600 hover:bg-emerald-700' }}">
                                    {{ $poll->is_active ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>

                            <form action="{{ route('panel.polls.destroy', $poll) }}" method="POST" onsubmit="return confirm('Delete this poll?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 bg-rose-100 text-[#ce0f2e] text-xs font-bold hover:bg-rose-200 cursor-pointer">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="space-y-2.5">
                        @foreach($poll->options as $opt)
                            @php $pct = round(($opt->votes_count / $total) * 100); @endphp
                            <div>
                                <div class="flex justify-between text-xs font-semibold mb-1">
                                    <span>{{ $opt->label }}</span>
                                    <span>{{ $opt->votes_count }} votes ({{ $pct }}%)</span>
                                </div>
                                <div class="w-full h-2 bg-slate-100">
                                    <div class="h-full bg-[#ce0f2e]" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="bg-white border hairline-border p-10 text-center text-sm text-slate-500">
                    No opinion polls created yet. Create one on the left.
                </div>
            @endforelse

            {{ $polls->links() }}
        </div>
    </div>

    <!-- Edit Poll Question + Options Modal -->
    <div id="poll-edit-modal" class="hidden fixed inset-0 z-50 bg-black/70 flex items-center justify-center p-4">
        <div class="bg-white border hairline-border max-w-lg w-full shadow-2xl">
            <div class="px-5 py-4 bg-[#121212] text-white flex items-center justify-between">
                <h3 class="font-editorial text-lg font-bold">Edit Poll &amp; Options</h3>
                <button type="button" onclick="document.getElementById('poll-edit-modal').classList.add('hidden')" class="text-lg font-bold cursor-pointer">✕</button>
            </div>
            <form id="poll-edit-form" method="POST" class="p-6 space-y-4 max-h-[80vh] overflow-y-auto">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Poll Question *</label>
                    <input type="text" name="question" id="pe-question" required class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-xs font-bold text-[#666666]">Poll Options</label>
                        <button type="button" onclick="addNewPollOptionRow()" class="text-xs font-bold text-[#ce0f2e] hover:underline cursor-pointer">
                            + Add Option
                        </button>
                    </div>
                    <div id="pe-options-list" class="space-y-2"></div>
                </div>

                <label class="flex items-center gap-2 text-xs font-semibold text-[#121212] pt-2 border-t hairline-border">
                    <input type="checkbox" name="is_active" id="pe-active" value="1" class="accent-[#ce0f2e]">
                    <span>Active on Homepage</span>
                </label>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('poll-edit-modal').classList.add('hidden')" class="px-4 py-2 border hairline-border text-xs font-bold cursor-pointer">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-[#ce0f2e] text-white text-xs font-bold uppercase cursor-pointer">Save Poll</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openPollEdit(data) {
            document.getElementById('poll-edit-form').action = data.update_url;
            document.getElementById('pe-question').value = data.question;
            document.getElementById('pe-active').checked = !!data.is_active;

            const list = document.getElementById('pe-options-list');
            list.innerHTML = '';

            (data.options || []).forEach(opt => {
                const row = document.createElement('div');
                row.className = 'flex items-center gap-2';
                row.innerHTML = `
                    <input type="text" name="existing_options[${opt.id}]" required class="flex-1 border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    <span class="text-[11px] text-[#666666] whitespace-nowrap">${opt.votes_count} votes</span>
                    <button type="button" onclick="this.parentElement.remove()" class="px-2.5 py-2 bg-rose-50 text-[#ce0f2e] text-xs font-bold cursor-pointer" title="Remove">✕</button>
                `;
                row.querySelector('input').value = opt.label;
                list.appendChild(row);
            });

            document.getElementById('poll-edit-modal').classList.remove('hidden');
        }

        function addNewPollOptionRow() {
            const list = document.getElementById('pe-options-list');
            const row = document.createElement('div');
            row.className = 'flex items-center gap-2';
            row.innerHTML = `
                <input type="text" name="new_options[]" placeholder="New option text..." class="flex-1 border hairline-border bg-white px-3 py-2 text-sm">
                <button type="button" onclick="this.parentElement.remove()" class="px-2.5 py-2 bg-rose-50 text-[#ce0f2e] text-xs font-bold cursor-pointer">✕</button>
            `;
            list.appendChild(row);
        }
    </script>
@endsection
