@extends('layouts.panel')

@section('heading', 'Contact & Advertisement Inquiries')

@section('content')
    <x-panel-kpi-grid :cards="[
        ['label' => 'Total Inquiries', 'value' => $kpis['total'], 'hint' => 'All received messages', 'border' => 'border-t-[#121212]'],
        ['label' => 'New / Unread', 'value' => $kpis['new'], 'hint' => 'Needs response', 'border' => 'border-t-amber-500', 'labelColor' => 'text-amber-700', 'valueColor' => 'text-amber-700'],
        ['label' => 'Contact Messages', 'value' => $kpis['contact'], 'hint' => 'General support', 'border' => 'border-t-indigo-600', 'labelColor' => 'text-indigo-700', 'valueColor' => 'text-indigo-700'],
        ['label' => 'Ad Requests', 'value' => $kpis['advertise'], 'hint' => 'Commercial leads', 'border' => 'border-t-[#ce0f2e]', 'labelColor' => 'text-[#ce0f2e]', 'valueColor' => 'text-[#ce0f2e]'],
    ]" />

    <form action="{{ route('panel.inquiries.index') }}" method="GET" class="bg-white border hairline-border p-4 mb-6 shadow-xs grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search sender name, email, company, subject..."
               class="sm:col-span-5 border hairline-border bg-[#f7f7f7] px-3.5 py-2 text-sm">
        <select name="type" class="sm:col-span-3 border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
            <option value="">All Types</option>
            <option value="contact" @selected($type === 'contact')>Contact Us</option>
            <option value="advertise" @selected($type === 'advertise')>Advertise With Us</option>
        </select>
        <select name="status" class="sm:col-span-2 border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
            <option value="">All Status</option>
            <option value="new" @selected($status === 'new')>New</option>
            <option value="reviewed" @selected($status === 'reviewed')>Reviewed</option>
            <option value="resolved" @selected($status === 'resolved')>Resolved</option>
        </select>
        <div class="sm:col-span-2 flex gap-2">
            <button type="submit" class="w-full py-2 bg-[#121212] hover:bg-[#ce0f2e] text-white text-xs font-bold uppercase cursor-pointer">Filter</button>
            @if($search !== '' || $type !== '' || $status !== '')
                <a href="{{ route('panel.inquiries.index') }}" class="px-2.5 py-2 border hairline-border text-xs font-bold">✕</a>
            @endif
        </div>
    </form>

    <div class="bg-white border hairline-border shadow-xs overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#f7f7f7] border-b hairline-border text-[11px] uppercase tracking-wider text-[#666666]">
                <tr>
                    <th class="px-4 py-3">Sender</th>
                    <th class="px-4 py-3">Type &amp; Details</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y hairline-border">
                @forelse($inquiries as $inq)
                    @php
                        $inqPayload = [
                            'type' => ucfirst($inq->type),
                            'name' => $inq->name,
                            'company' => $inq->company_name ?? '—',
                            'email' => $inq->email,
                            'phone' => $inq->phone ?? '—',
                            'subject' => $inq->subject ?? '—',
                            'ad_slot' => $inq->ad_slot ?? '—',
                            'budget' => $inq->budget ?? '—',
                            'message' => $inq->message,
                            'date' => $inq->created_at?->format('d M Y, h:i A') ?? '',
                        ];
                    @endphp
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <p class="font-bold text-[#121212]">{{ $inq->name }} @if($inq->company_name) <span class="text-xs text-[#ce0f2e]">({{ $inq->company_name }})</span> @endif</p>
                            <p class="text-xs text-[#666666]">{{ $inq->email }} @if($inq->phone) • {{ $inq->phone }} @endif</p>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-block text-[10px] font-bold uppercase px-2 py-0.5 border mb-1 {{ $inq->type === 'advertise' ? 'bg-red-50 text-[#ce0f2e] border-red-200' : 'bg-indigo-50 text-indigo-700 border-indigo-200' }}">
                                {{ $inq->type === 'advertise' ? 'Advertise Lead' : 'Contact Message' }}
                            </span>
                            <p class="text-xs font-semibold text-[#121212] line-clamp-1">{{ $inq->subject }}</p>
                            @if($inq->budget)
                                <p class="text-[11px] text-[#666666]">Budget: {{ $inq->budget }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <form action="{{ route('panel.inquiries.status', $inq) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="border hairline-border bg-white px-2.5 py-1 text-xs font-bold">
                                    <option value="new" @selected($inq->status === 'new')>New</option>
                                    <option value="reviewed" @selected($inq->status === 'reviewed')>Reviewed</option>
                                    <option value="resolved" @selected($inq->status === 'resolved')>Resolved</option>
                                </select>
                            </form>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                            <button type="button" onclick='openInquiryModal(@json($inqPayload))' class="text-xs font-bold text-[#121212] hover:text-[#ce0f2e] cursor-pointer">View Details</button>
                            <form action="{{ route('panel.inquiries.destroy', $inq) }}" method="POST" class="inline" onsubmit="return confirm('Delete inquiry?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-[#ce0f2e] hover:underline cursor-pointer">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-10 text-center text-slate-500">No inquiries found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $inquiries->links() }}
    </div>

    <!-- Inquiry View Modal -->
    <div id="inq-modal" class="hidden fixed inset-0 z-50 bg-black/70 flex items-center justify-center p-4">
        <div class="bg-white border hairline-border max-w-lg w-full shadow-2xl">
            <div class="px-5 py-4 bg-[#121212] text-white flex items-center justify-between">
                <h3 class="font-editorial text-lg font-bold">Inquiry Details</h3>
                <button type="button" onclick="document.getElementById('inq-modal').classList.add('hidden')" class="text-lg font-bold cursor-pointer">✕</button>
            </div>
            <div class="p-6 space-y-3 text-sm">
                <div class="grid grid-cols-2 gap-3">
                    <div><span class="text-xs text-[#666666] block">Type</span><strong id="im-type" class="text-[#ce0f2e]"></strong></div>
                    <div><span class="text-xs text-[#666666] block">Received</span><span id="im-date"></span></div>
                    <div><span class="text-xs text-[#666666] block">Name</span><strong id="im-name"></strong></div>
                    <div><span class="text-xs text-[#666666] block">Company</span><span id="im-company"></span></div>
                    <div><span class="text-xs text-[#666666] block">Email</span><span id="im-email"></span></div>
                    <div><span class="text-xs text-[#666666] block">Phone</span><span id="im-phone"></span></div>
                    <div><span class="text-xs text-[#666666] block">Ad Slot</span><span id="im-slot"></span></div>
                    <div><span class="text-xs text-[#666666] block">Budget</span><span id="im-budget"></span></div>
                </div>
                <div class="pt-3 border-t hairline-border">
                    <span class="text-xs text-[#666666] block mb-1">Subject</span>
                    <p id="im-subject" class="font-bold"></p>
                </div>
                <div>
                    <span class="text-xs text-[#666666] block mb-1">Message</span>
                    <p id="im-message" class="bg-[#f7f7f7] p-3 border hairline-border whitespace-pre-line"></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openInquiryModal(d) {
            document.getElementById('im-type').textContent = d.type;
            document.getElementById('im-date').textContent = d.date;
            document.getElementById('im-name').textContent = d.name;
            document.getElementById('im-company').textContent = d.company;
            document.getElementById('im-email').textContent = d.email;
            document.getElementById('im-phone').textContent = d.phone;
            document.getElementById('im-slot').textContent = d.ad_slot;
            document.getElementById('im-budget').textContent = d.budget;
            document.getElementById('im-subject').textContent = d.subject;
            document.getElementById('im-message').textContent = d.message;
            document.getElementById('inq-modal').classList.remove('hidden');
        }
    </script>
@endsection
