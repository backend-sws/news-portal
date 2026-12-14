@extends('layouts.panel')

@section('heading', 'Author / Reporter Applications')

@section('content')
    <x-panel-kpi-grid :cards="[
        ['label' => 'Total Applications', 'value' => $kpis['total'], 'hint' => 'All registered authors', 'border' => 'border-t-[#121212]'],
        ['label' => 'Pending Review', 'value' => $kpis['pending'], 'hint' => 'Awaiting decision', 'border' => 'border-t-amber-500', 'labelColor' => 'text-amber-700', 'valueColor' => 'text-amber-700'],
        ['label' => 'Approved Authors', 'value' => $kpis['approved'], 'hint' => 'Active reporters', 'border' => 'border-t-emerald-600', 'labelColor' => 'text-emerald-700', 'valueColor' => 'text-emerald-700'],
        ['label' => 'Declined', 'value' => $kpis['rejected'], 'hint' => 'Rejected applications', 'border' => 'border-t-[#ce0f2e]', 'labelColor' => 'text-[#ce0f2e]', 'valueColor' => 'text-[#ce0f2e]'],
    ]" />

    <form action="{{ route('panel.users.applications') }}" method="GET" class="bg-white border hairline-border p-4 mb-6 shadow-xs grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
        <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search applicant name, email, phone, district..."
               class="sm:col-span-7 border hairline-border bg-[#f7f7f7] px-3.5 py-2 text-sm focus:border-[#ce0f2e] focus:bg-white focus:outline-none">
        <select name="status" class="sm:col-span-3 border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
            <option value="">All Applications</option>
            <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>Pending Approval</option>
            <option value="approved" @selected(($filters['status'] ?? '') === 'approved')>Approved</option>
            <option value="rejected" @selected(($filters['status'] ?? '') === 'rejected')>Rejected</option>
        </select>
        <div class="sm:col-span-2 flex gap-2">
            <button type="submit" class="w-full py-2 bg-[#121212] hover:bg-[#ce0f2e] text-white text-xs font-bold uppercase cursor-pointer">Filter</button>
            @if(array_filter($filters ?? []))
                <a href="{{ route('panel.users.applications') }}" class="px-2.5 py-2 border hairline-border text-xs font-bold">✕</a>
            @endif
        </div>
    </form>

    <div class="bg-white border hairline-border shadow-xs overflow-x-auto">
        <div class="px-4 py-2.5 border-b hairline-border text-xs text-[#666666]">
            Showing <strong>{{ $applications->firstItem() ?? 0 }}</strong> to <strong>{{ $applications->lastItem() ?? 0 }}</strong> of <strong>{{ $applications->total() }}</strong> applications
        </div>
        <table class="w-full text-left text-sm">
            <thead class="bg-[#f7f7f7] border-b hairline-border text-[11px] uppercase tracking-wider text-[#666666]">
                <tr>
                    <th class="px-4 py-3">Applicant</th>
                    <th class="px-4 py-3">District &amp; Experience</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Actions &amp; Admin Decision</th>
                </tr>
            </thead>
            <tbody class="divide-y hairline-border">
                @forelse($applications as $applicant)
                    @php
                        $payload = [
                            'id' => $applicant->id,
                            'name' => $applicant->name,
                            'email' => $applicant->email,
                            'phone' => $applicant->phone ?? '',
                            'district' => $applicant->district ?? '',
                            'designation' => $applicant->designation ?? '',
                            'experience' => $applicant->experience ?? '',
                            'bio' => $applicant->bio ?? '',
                            'status' => ucfirst($applicant->application_status),
                            'rejection_reason' => $applicant->rejection_reason ?? '',
                            'applied_at' => $applicant->created_at?->format('d M Y, h:i A') ?? '',
                            'update_url' => route('panel.users.update', $applicant),
                        ];
                    @endphp
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <p class="font-bold text-[#121212]">{{ $applicant->name }}</p>
                            <p class="text-xs text-[#666666]">{{ $applicant->email }} • {{ $applicant->phone }}</p>
                            @if($applicant->bio)
                                <p class="text-xs text-slate-600 mt-1 max-w-md line-clamp-1">{{ $applicant->bio }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <p class="font-bold text-[#121212]">{{ $applicant->district }}</p>
                            <p class="text-[#666666]">{{ $applicant->experience ?? 'New Reporter' }}</p>
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $statusBadge = match ($applicant->application_status) {
                                    'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'pending' => 'bg-amber-100 text-amber-800 border-amber-200',
                                    default => 'bg-rose-100 text-[#ce0f2e] border-rose-200',
                                };
                            @endphp
                            <span class="text-xs font-bold px-2.5 py-1 border {{ $statusBadge }}">
                                {{ ucfirst($applicant->application_status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex flex-wrap items-center justify-end gap-2">
                                <button type="button" onclick='openApplicantView(@json($payload))'
                                        class="px-2.5 py-1.5 border hairline-border text-xs font-bold text-[#121212] hover:border-[#121212] cursor-pointer">
                                    View Details
                                </button>
                                <button type="button" onclick='openApplicantEdit(@json($payload))'
                                        class="px-2.5 py-1.5 border border-indigo-200 bg-indigo-50 text-indigo-700 text-xs font-bold hover:bg-indigo-100 cursor-pointer">
                                    Edit
                                </button>
                                @if($applicant->application_status !== 'approved')
                                    <form action="{{ route('panel.users.applications.approve', $applicant) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700 cursor-pointer">
                                            ✓ Approve
                                        </button>
                                    </form>
                                @endif
                                @if($applicant->application_status === 'pending')
                                    <form action="{{ route('panel.users.applications.reject', $applicant) }}" method="POST" class="flex items-center gap-1">
                                        @csrf
                                        <input type="text" name="rejection_reason" required placeholder="Reason..." class="border border-rose-200 px-2 py-1 text-xs w-28">
                                        <button type="submit" class="px-2.5 py-1.5 bg-[#ce0f2e] text-white text-xs font-bold hover:bg-[#a50c25] cursor-pointer">
                                            Reject
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-10 text-center text-slate-500">No applications match your filter criteria.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">
        {{ $applications->links() }}
    </div>

    <!-- View Details Modal -->
    <div id="applicant-view-modal" class="hidden fixed inset-0 z-50 bg-black/70 flex items-center justify-center p-4">
        <div class="bg-white border hairline-border max-w-lg w-full shadow-2xl">
            <div class="px-5 py-4 border-b hairline-border flex items-center justify-between bg-[#121212] text-white">
                <h3 class="font-editorial text-lg font-bold">Applicant Profile Details</h3>
                <button type="button" onclick="document.getElementById('applicant-view-modal').classList.add('hidden')" class="text-lg font-bold cursor-pointer">✕</button>
            </div>
            <div class="p-6 space-y-3 text-sm">
                <div class="grid grid-cols-2 gap-3">
                    <div><span class="text-xs text-[#666666] block">Name</span><strong id="av-name"></strong></div>
                    <div><span class="text-xs text-[#666666] block">Status</span><strong id="av-status" class="text-[#ce0f2e]"></strong></div>
                    <div><span class="text-xs text-[#666666] block">Email</span><span id="av-email"></span></div>
                    <div><span class="text-xs text-[#666666] block">Phone</span><span id="av-phone"></span></div>
                    <div><span class="text-xs text-[#666666] block">District Beat</span><strong id="av-district"></strong></div>
                    <div><span class="text-xs text-[#666666] block">Experience</span><span id="av-experience"></span></div>
                    <div><span class="text-xs text-[#666666] block">Designation</span><span id="av-designation"></span></div>
                    <div><span class="text-xs text-[#666666] block">Applied On</span><span id="av-applied"></span></div>
                </div>
                <div class="pt-3 border-t hairline-border">
                    <span class="text-xs text-[#666666] block mb-1">Journalism Bio</span>
                    <p id="av-bio" class="text-slate-700 leading-relaxed bg-[#f7f7f7] p-3 border hairline-border"></p>
                </div>
                <div id="av-reason-wrap" class="hidden pt-2">
                    <span class="text-xs text-[#ce0f2e] font-bold block mb-1">Rejection Reason</span>
                    <p id="av-reason" class="text-xs text-rose-800 bg-rose-50 p-2.5 border border-rose-200"></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Applicant Modal -->
    <div id="applicant-edit-modal" class="hidden fixed inset-0 z-50 bg-black/70 flex items-center justify-center p-4">
        <div class="bg-white border hairline-border max-w-lg w-full shadow-2xl">
            <div class="px-5 py-4 border-b hairline-border flex items-center justify-between bg-[#121212] text-white">
                <h3 class="font-editorial text-lg font-bold">Edit Applicant Information</h3>
                <button type="button" onclick="document.getElementById('applicant-edit-modal').classList.add('hidden')" class="text-lg font-bold cursor-pointer">✕</button>
            </div>
            <form id="applicant-edit-form" method="POST" class="p-6 space-y-3.5 text-sm">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Full Name *</label>
                        <input type="text" name="name" id="ae-name" required class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Phone</label>
                        <input type="text" name="phone" id="ae-phone" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Email *</label>
                    <input type="email" name="email" id="ae-email" required class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">District</label>
                        <select name="district" id="ae-district" class="w-full border hairline-border bg-[#f7f7f7] px-2 py-2 text-sm">
                            <x-district-options />
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Designation</label>
                        <input type="text" name="designation" id="ae-designation" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Experience</label>
                        <input type="text" name="experience" id="ae-experience" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Bio</label>
                    <textarea name="bio" id="ae-bio" rows="3" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('applicant-edit-modal').classList.add('hidden')" class="px-4 py-2 border hairline-border text-xs font-bold cursor-pointer">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-[#ce0f2e] text-white text-xs font-bold uppercase cursor-pointer">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openApplicantView(data) {
            document.getElementById('av-name').textContent = data.name;
            document.getElementById('av-status').textContent = data.status;
            document.getElementById('av-email').textContent = data.email;
            document.getElementById('av-phone').textContent = data.phone || '—';
            document.getElementById('av-district').textContent = data.district || '—';
            document.getElementById('av-experience').textContent = data.experience || '—';
            document.getElementById('av-designation').textContent = data.designation || '—';
            document.getElementById('av-applied').textContent = data.applied_at || '—';
            document.getElementById('av-bio').textContent = data.bio || 'No bio provided.';
            const reasonWrap = document.getElementById('av-reason-wrap');
            if (data.rejection_reason) {
                document.getElementById('av-reason').textContent = data.rejection_reason;
                reasonWrap.classList.remove('hidden');
            } else {
                reasonWrap.classList.add('hidden');
            }
            document.getElementById('applicant-view-modal').classList.remove('hidden');
        }

        function openApplicantEdit(data) {
            document.getElementById('applicant-edit-form').action = data.update_url;
            document.getElementById('ae-name').value = data.name;
            document.getElementById('ae-email').value = data.email;
            document.getElementById('ae-phone').value = data.phone;
            document.getElementById('ae-district').value = data.district;
            document.getElementById('ae-designation').value = data.designation;
            document.getElementById('ae-experience').value = data.experience;
            document.getElementById('ae-bio').value = data.bio;
            document.getElementById('applicant-edit-modal').classList.remove('hidden');
        }
    </script>
@endsection
