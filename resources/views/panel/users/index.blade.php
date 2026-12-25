@extends('layouts.panel')

@section('heading', 'All Users & Impersonation Directory')

@section('content')
    <x-panel-kpi-grid :cards="[
        ['label' => 'Total Users', 'value' => $kpis['total'], 'hint' => 'All registered accounts', 'border' => 'border-t-[#121212]'],
        ['label' => 'Active Users', 'value' => $kpis['active'], 'hint' => 'Enabled accounts', 'border' => 'border-t-emerald-600', 'labelColor' => 'text-emerald-700', 'valueColor' => 'text-emerald-700'],
        ['label' => 'Pending Approval', 'value' => $kpis['pending'], 'hint' => 'Awaiting verification', 'border' => 'border-t-amber-500', 'labelColor' => 'text-amber-700', 'valueColor' => 'text-amber-700'],
        ['label' => 'Total User Views', 'value' => $kpis['views'], 'hint' => 'Combined readership', 'border' => 'border-t-[#ce0f2e]', 'labelColor' => 'text-[#ce0f2e]', 'valueColor' => 'text-[#ce0f2e]'],
    ]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-4 bg-white border hairline-border p-5 shadow-xs h-fit">
            <div class="flex items-center gap-2 pb-3 mb-4 border-b hairline-border">
                <span class="w-2 h-2 bg-[#ce0f2e]"></span>
                <h2 class="text-xs font-bold uppercase tracking-widest text-[#121212]">Add New User / Staff</h2>
            </div>

            <form action="{{ route('panel.users.store') }}" method="POST" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Full Name *</label>
                    <input type="text" name="name" required class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Email Address *</label>
                    <input type="email" name="email" required class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Password *</label>
                    <input type="password" name="password" required class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Role *</label>
                        <select name="role" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                            @foreach($roles as $role)
                                <option value="{{ $role->value }}">{{ $role->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">District</label>
                        <select name="district" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                            <x-district-options :selected="old('district', 'पटना')" />
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Designation</label>
                    <input type="text" name="designation" placeholder="e.g. Senior Bureau Chief" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>
                <button type="submit" class="w-full py-2.5 bg-[#ce0f2e] hover:bg-[#a50c25] text-white text-xs font-bold uppercase tracking-wider transition cursor-pointer">
                    Create User Account
                </button>
            </form>
        </div>

        <div class="lg:col-span-8 space-y-4">
            <form action="{{ route('panel.users.index') }}" method="GET" class="bg-white border hairline-border p-4 shadow-xs grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search name, email, phone, district..."
                       class="sm:col-span-5 border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                <select name="role" class="sm:col-span-3 border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    <option value="">All Roles</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->value }}" @selected(($filters['role'] ?? '') === $role->value)>{{ $role->label() }}</option>
                    @endforeach
                </select>
                <select name="status" class="sm:col-span-2 border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    <option value="">All Status</option>
                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>Active</option>
                    <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Suspended</option>
                    <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>Pending</option>
                    <option value="approved" @selected(($filters['status'] ?? '') === 'approved')>Approved</option>
                    <option value="rejected" @selected(($filters['status'] ?? '') === 'rejected')>Rejected</option>
                </select>
                <div class="sm:col-span-2 flex gap-2">
                    <button type="submit" class="w-full py-2 bg-[#121212] hover:bg-[#ce0f2e] text-white text-xs font-bold uppercase cursor-pointer">Filter</button>
                    @if(array_filter($filters ?? []))
                        <a href="{{ route('panel.users.index') }}" class="px-2.5 py-2 border hairline-border text-xs font-bold">✕</a>
                    @endif
                </div>
            </form>

            <div class="bg-white border hairline-border shadow-xs overflow-x-auto">
                <div class="px-4 py-2.5 border-b hairline-border text-xs text-[#666666]">
                    Showing <strong>{{ $users->firstItem() ?? 0 }}</strong> to <strong>{{ $users->lastItem() ?? 0 }}</strong> of <strong>{{ $users->total() }}</strong> total users
                </div>
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#f7f7f7] border-b hairline-border text-[11px] uppercase tracking-wider text-[#666666]">
                        <tr>
                            <th class="px-4 py-3">User</th>
                            <th class="px-4 py-3">Role</th>
                            <th class="px-4 py-3">Stories / Views</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Profile &amp; Impersonate</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y hairline-border">
                        @forelse($users as $staff)
                            @php
                                $staffData = [
                                    'name' => $staff->name,
                                    'email' => $staff->email,
                                    'phone' => $staff->phone ?? '',
                                    'avatar' => $staff->avatar_url,
                                    'district' => $staff->district ?? '',
                                    'designation' => $staff->designation ?? '',
                                    'experience' => $staff->experience ?? '',
                                    'bio' => $staff->bio ?? '',
                                    'role' => $staff->role->value,
                                    'role_label' => $staff->role->label(),
                                    'app_status' => ucfirst($staff->application_status),
                                    'stories' => $staff->articles_count,
                                    'views' => number_format((int) $staff->articles_sum_views_count),
                                    'last_login' => $staff->last_login_at?->diffForHumans() ?? 'Never',
                                    'public_url' => route('portal.author', $staff),
                                    'update_url' => route('panel.users.update', $staff),
                                ];
                            @endphp
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $staff->avatar_url }}" alt="{{ $staff->name }}" class="w-9 h-9 rounded-full object-cover shrink-0">
                                        <div>
                                            <p class="font-bold text-[#121212]">{{ $staff->name }}</p>
                                            <p class="text-xs text-[#666666]">{{ $staff->email }} • {{ $staff->district }}</p>
                                            @if($staff->application_status !== 'approved')
                                                <span class="inline-block mt-0.5 text-[10px] font-bold uppercase px-1.5 py-0.5 border {{ $staff->application_status === 'pending' ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-rose-50 text-[#ce0f2e] border-rose-200' }}">
                                                    {{ ucfirst($staff->application_status) }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <form action="{{ route('panel.users.role', $staff) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" onchange="this.form.submit()" class="border hairline-border bg-white px-2 py-1 text-xs font-semibold">
                                            @foreach($roles as $role)
                                                <option value="{{ $role->value }}" @selected($staff->role === $role)>{{ $role->label() }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <p class="font-bold text-[#121212]">{{ $staff->articles_count }} stories</p>
                                    <p class="text-[#666666]">{{ number_format((int) $staff->articles_sum_views_count) }} views</p>
                                </td>
                                <td class="px-4 py-3">
                                    <form action="{{ route('panel.users.toggle', $staff) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-xs font-bold px-2.5 py-1 border cursor-pointer {{ $staff->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-[#ce0f2e] border-rose-200' }}">
                                            {{ $staff->is_active ? 'Active' : 'Suspended' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" onclick='openStaffView(@json($staffData))'
                                                class="px-2.5 py-1 border hairline-border text-xs font-bold text-[#121212] hover:border-[#121212] cursor-pointer">
                                            Profile
                                        </button>
                                        <button type="button" onclick='openStaffEdit(@json($staffData))'
                                                class="px-2.5 py-1 border border-indigo-200 bg-indigo-50 text-indigo-700 text-xs font-bold hover:bg-indigo-100 cursor-pointer">
                                            Edit
                                        </button>
                                        @if((int) auth()->id() !== (int) $staff->id)
                                            <form action="{{ route('panel.users.impersonate', $staff) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" title="Sign in as {{ $staff->name }}"
                                                        class="px-2.5 py-1 bg-[#121212] hover:bg-[#ce0f2e] text-white text-xs font-bold transition cursor-pointer">
                                                    Impersonate
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No users match your filters.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $users->links() }}
        </div>
    </div>

    <!-- User Profile Modal -->
    <div id="staff-view-modal" class="hidden fixed inset-0 z-50 bg-black/70 flex items-center justify-center p-4">
        <div class="bg-white border hairline-border max-w-lg w-full shadow-2xl">
            <div class="px-5 py-4 bg-[#121212] text-white flex items-center justify-between">
                <h3 class="font-editorial text-lg font-bold">User Profile Details</h3>
                <button type="button" onclick="document.getElementById('staff-view-modal').classList.add('hidden')" class="text-lg font-bold cursor-pointer">✕</button>
            </div>
            <div class="p-6 space-y-4 text-sm">
                <div class="flex items-center justify-between gap-4 pb-4 border-b hairline-border">
                    <div class="flex items-center gap-3">
                        <img id="sv-avatar" src="" alt="User" class="w-14 h-14 rounded-full object-cover border-2 border-[#ce0f2e]">
                        <div>
                            <strong id="sv-name" class="text-base block"></strong>
                            <span id="sv-role" class="text-xs font-bold text-[#ce0f2e]"></span>
                            <span class="mx-1 text-slate-300">•</span>
                            <span id="sv-status" class="text-xs font-semibold text-slate-600"></span>
                        </div>
                    </div>
                    <a id="sv-public-link" href="#" target="_blank" class="px-3 py-1.5 border hairline-border text-xs font-bold hover:border-[#ce0f2e]">Public Page ↗</a>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div><span class="text-xs text-[#666666] block">Email</span><span id="sv-email"></span></div>
                    <div><span class="text-xs text-[#666666] block">Phone</span><span id="sv-phone"></span></div>
                    <div><span class="text-xs text-[#666666] block">District</span><strong id="sv-district"></strong></div>
                    <div><span class="text-xs text-[#666666] block">Last Login</span><span id="sv-login"></span></div>
                    <div><span class="text-xs text-[#666666] block">Total Stories</span><strong id="sv-stories"></strong></div>
                    <div><span class="text-xs text-[#666666] block">Total Views</span><strong id="sv-views"></strong></div>
                </div>
                <div class="pt-3 border-t hairline-border">
                    <span class="text-xs text-[#666666] block mb-1">Bio</span>
                    <p id="sv-bio" class="bg-[#f7f7f7] p-3 border hairline-border text-xs"></p>
                </div>
            </div>
        </div>
    </div>

    <!-- User Edit Modal -->
    <div id="staff-edit-modal" class="hidden fixed inset-0 z-50 bg-black/70 flex items-center justify-center p-4">
        <div class="bg-white border hairline-border max-w-lg w-full max-h-[90vh] overflow-y-auto shadow-2xl">
            <div class="px-5 py-4 bg-[#121212] text-white flex items-center justify-between">
                <h3 class="font-editorial text-lg font-bold">Edit User Profile</h3>
                <button type="button" onclick="document.getElementById('staff-edit-modal').classList.add('hidden')" class="text-lg font-bold cursor-pointer">✕</button>
            </div>
            <form id="staff-edit-form" method="POST" enctype="multipart/form-data" class="p-6 space-y-3.5 text-sm">
                @csrf
                @method('PUT')
                <div class="flex flex-wrap items-center gap-3 pb-3 border-b hairline-border">
                    <img id="se-avatar-preview" src="" alt="Avatar" class="w-14 h-14 rounded-full object-cover border-2 border-[#ce0f2e] shrink-0">
                    <div class="flex-1 min-w-[200px] space-y-1">
                        <label for="se-avatar-input" class="block text-xs font-bold text-[#666666]">Profile Photo</label>
                        <div class="flex flex-wrap items-center gap-2">
                            <input type="file" id="se-avatar-input" name="avatar" accept="image/*"
                                   data-media-preview
                                   data-preview-img="#se-avatar-preview"
                                   data-preview-status="#se-avatar-status"
                                   data-preview-clear="#se-avatar-clear"
                                   data-max-mb="5"
                                   class="text-xs text-slate-600 file:mr-2 file:px-2.5 file:py-1 file:border file:border-slate-300 file:bg-[#f7f7f7] file:text-xs file:font-bold file:cursor-pointer">
                            <button type="button" id="se-avatar-clear" class="hidden px-2 py-0.5 border hairline-border text-[11px] font-bold text-[#ce0f2e] cursor-pointer">✕ Reset</button>
                        </div>
                        <p id="se-avatar-status" role="status" aria-live="polite" class="hidden inline-block text-[11px] font-semibold px-2 py-0.5 border"></p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Full Name *</label>
                        <input type="text" name="name" id="se-name" required class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Phone</label>
                        <input type="text" name="phone" id="se-phone" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Email *</label>
                    <input type="email" name="email" id="se-email" required class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Role</label>
                        <select name="role" id="se-role" class="w-full border hairline-border bg-[#f7f7f7] px-2 py-2 text-sm">
                            @foreach($roles as $role)
                                <option value="{{ $role->value }}">{{ $role->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">District</label>
                        <select name="district" id="se-district" class="w-full border hairline-border bg-[#f7f7f7] px-2 py-2 text-sm">
                            <x-district-options />
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Designation</label>
                        <input type="text" name="designation" id="se-designation" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Bio</label>
                    <textarea name="bio" id="se-bio" rows="3" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm"></textarea>
                </div>
                <div class="pt-3 border-t hairline-border space-y-2.5">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#ce0f2e]">Reset Password (Optional)</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="se-password" class="block text-xs font-bold text-[#666666] mb-1">New Password</label>
                            <input type="password" name="password" id="se-password" minlength="8" autocomplete="new-password" placeholder="Min 8 chars (leave blank to keep)"
                                   class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label for="se-password-confirm" class="block text-xs font-bold text-[#666666] mb-1">Confirm Password</label>
                            <input type="password" name="password_confirmation" id="se-password-confirm" minlength="8" autocomplete="new-password" placeholder="Re-enter new password"
                                   class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('staff-edit-modal').classList.add('hidden')" class="px-4 py-2 border hairline-border text-xs font-bold cursor-pointer">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-[#ce0f2e] text-white text-xs font-bold uppercase cursor-pointer">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openStaffView(data) {
            document.getElementById('sv-avatar').src = data.avatar;
            document.getElementById('sv-name').textContent = data.name;
            document.getElementById('sv-role').textContent = data.role_label;
            document.getElementById('sv-status').textContent = data.app_status;
            document.getElementById('sv-public-link').href = data.public_url;
            document.getElementById('sv-email').textContent = data.email;
            document.getElementById('sv-phone').textContent = data.phone || '—';
            document.getElementById('sv-district').textContent = data.district || '—';
            document.getElementById('sv-login').textContent = data.last_login;
            document.getElementById('sv-stories').textContent = data.stories;
            document.getElementById('sv-views').textContent = data.views;
            document.getElementById('sv-bio').textContent = data.bio || 'No bio provided.';
            document.getElementById('staff-view-modal').classList.remove('hidden');
        }

        function openStaffEdit(data) {
            document.getElementById('staff-edit-form').action = data.update_url;
            const avatarPreview = document.getElementById('se-avatar-preview');
            avatarPreview.dataset.initialSrc = data.avatar;
            avatarPreview.src = data.avatar;
            if (window.resetMediaPreview) {
                window.resetMediaPreview('#se-avatar-input');
            }
            document.getElementById('se-name').value = data.name;
            document.getElementById('se-email').value = data.email;
            document.getElementById('se-phone').value = data.phone;
            document.getElementById('se-role').value = data.role;
            document.getElementById('se-district').value = data.district;
            document.getElementById('se-designation').value = data.designation;
            document.getElementById('se-bio').value = data.bio;
            document.getElementById('se-password').value = '';
            document.getElementById('se-password-confirm').value = '';
            document.getElementById('staff-edit-modal').classList.remove('hidden');
        }
    </script>
@endsection
