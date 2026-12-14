@extends('layouts.panel')

@section('heading', 'Profile Settings & Security')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Left 7 cols: Profile Details & Avatar Upload -->
        <div class="lg:col-span-7 bg-white border hairline-border p-6 shadow-xs">
            <div class="flex items-center gap-2 pb-3 mb-5 border-b hairline-border">
                <span class="w-2 h-2 bg-[#ce0f2e]"></span>
                <h2 class="text-xs font-bold uppercase tracking-widest text-[#121212]">Editorial Profile Information</h2>
            </div>

            <form action="{{ route('panel.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="flex flex-wrap items-center gap-4 pb-4 border-b hairline-border">
                    <img id="avatar-preview" src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-16 h-16 rounded-full object-cover border-2 border-[#ce0f2e] shrink-0">
                    <div class="flex-1 min-w-[200px] space-y-1.5">
                        <label for="profile-avatar-input" class="block text-xs font-bold text-[#121212]">Profile Photo</label>
                        <div class="flex flex-wrap items-center gap-2">
                            <input type="file" id="profile-avatar-input" name="avatar" accept="image/*"
                                   data-media-preview
                                   data-preview-img="#avatar-preview"
                                   data-preview-status="#avatar-status"
                                   data-preview-clear="#avatar-clear"
                                   data-max-mb="5"
                                   aria-describedby="profile-avatar-help"
                                   class="text-xs text-slate-600 file:mr-2.5 file:px-3 file:py-1.5 file:border file:border-slate-300 file:bg-[#f7f7f7] file:text-xs file:font-bold file:text-[#121212] hover:file:border-[#ce0f2e] file:cursor-pointer">
                            <button type="button" id="avatar-clear" class="hidden px-2.5 py-1 border hairline-border text-[11px] font-bold text-[#ce0f2e] hover:bg-rose-50 cursor-pointer">
                                ✕ Reset
                            </button>
                        </div>
                        <p id="profile-avatar-help" class="text-[11px] text-[#666666]">JPG, PNG or WEBP up to 5MB</p>
                        <p id="avatar-status" role="status" aria-live="polite" class="hidden inline-block text-[11px] font-semibold px-2 py-0.5 border"></p>
                        @error('avatar') <p class="text-xs text-[#ce0f2e] font-semibold mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#666666] mb-1">Full Name *</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full border hairline-border bg-[#f7f7f7] px-3.5 py-2.5 text-sm focus:border-[#ce0f2e] focus:bg-white focus:outline-none">
                        @error('name') <p class="text-xs text-[#ce0f2e] font-semibold mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#666666] mb-1">Email Address *</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                               class="w-full border hairline-border bg-[#f7f7f7] px-3.5 py-2.5 text-sm focus:border-[#ce0f2e] focus:bg-white focus:outline-none">
                        @error('email') <p class="text-xs text-[#ce0f2e] font-semibold mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#666666] mb-1">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                               class="w-full border hairline-border bg-[#f7f7f7] px-3.5 py-2.5 text-sm focus:border-[#ce0f2e] focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#666666] mb-1">Designation</label>
                        <input type="text" name="designation" value="{{ old('designation', $user->designation) }}"
                               class="w-full border hairline-border bg-[#f7f7f7] px-3.5 py-2.5 text-sm focus:border-[#ce0f2e] focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#666666] mb-1">Reporting District</label>
                        <select name="district" class="w-full border hairline-border bg-[#f7f7f7] px-3.5 py-2.5 text-sm">
                            <x-district-options :selected="old('district', $user->district)" />
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#666666] mb-1">Experience</label>
                    <input type="text" name="experience" value="{{ old('experience', $user->experience) }}" placeholder="e.g. 5 Years in Digital Journalism"
                           class="w-full border hairline-border bg-[#f7f7f7] px-3.5 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#666666] mb-1">Public Author Bio</label>
                    <textarea name="bio" rows="3" class="w-full border hairline-border bg-[#f7f7f7] px-3.5 py-2.5 text-sm focus:border-[#ce0f2e] focus:bg-white focus:outline-none">{{ old('bio', $user->bio) }}</textarea>
                </div>

                <button type="submit" class="px-6 py-2.5 bg-[#ce0f2e] hover:bg-[#a50c25] text-white text-xs font-bold uppercase tracking-wider transition cursor-pointer">
                    Save Profile Changes
                </button>
            </form>
        </div>

        <!-- Right 5 cols: Robust Change Password + Account Status -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white border hairline-border p-6 shadow-xs">
                <div class="flex items-center gap-2 pb-3 mb-5 border-b hairline-border">
                    <span class="w-2 h-2 bg-[#121212]"></span>
                    <h2 class="text-xs font-bold uppercase tracking-widest text-[#121212]">Change Password (Security)</h2>
                </div>

                <form action="{{ route('panel.profile.password') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#666666] mb-1">Current Password *</label>
                        <input type="password" name="current_password" required placeholder="Enter current password"
                               class="w-full border hairline-border bg-[#f7f7f7] px-3.5 py-2.5 text-sm focus:border-[#ce0f2e] focus:bg-white focus:outline-none">
                        @error('current_password') <p class="text-xs text-[#ce0f2e] font-semibold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#666666] mb-1">New Password *</label>
                        <input type="password" name="password" required placeholder="Min 8 chars with letters & numbers"
                               class="w-full border hairline-border bg-[#f7f7f7] px-3.5 py-2.5 text-sm focus:border-[#ce0f2e] focus:bg-white focus:outline-none">
                        @error('password') <p class="text-xs text-[#ce0f2e] font-semibold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#666666] mb-1">Confirm New Password *</label>
                        <input type="password" name="password_confirmation" required placeholder="Re-enter new password"
                               class="w-full border hairline-border bg-[#f7f7f7] px-3.5 py-2.5 text-sm focus:border-[#ce0f2e] focus:bg-white focus:outline-none">
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-[#121212] hover:bg-[#ce0f2e] text-white text-xs font-bold uppercase tracking-wider transition cursor-pointer">
                        Update Password
                    </button>
                </form>
            </div>

            <div class="bg-[#121212] text-white p-5 border-l-4 border-[#ce0f2e]">
                <h3 class="text-xs font-bold uppercase tracking-widest text-white/60 mb-3">Account Summary</h3>
                <div class="space-y-2 text-xs">
                    <div class="flex justify-between"><span class="text-white/60">Role:</span> <strong>{{ $user->role->label() }}</strong></div>
                    <div class="flex justify-between"><span class="text-white/60">Account Status:</span> <strong class="text-emerald-400">{{ $user->is_active ? 'Active' : 'Suspended' }}</strong></div>
                    <div class="flex justify-between"><span class="text-white/60">Last Login:</span> <span>{{ $user->last_login_at?->diffForHumans() ?? 'Just now' }}</span></div>
                    <div class="flex justify-between"><span class="text-white/60">Member Since:</span> <span>{{ $user->created_at?->format('d M Y') }}</span></div>
                </div>
            </div>
        </div>
    </div>
@endsection
