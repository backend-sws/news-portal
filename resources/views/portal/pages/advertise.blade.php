@extends('layouts.portal')

@php $brandFull = trim(($siteSettings['brand_name_primary'] ?? 'FIRST').' '.($siteSettings['brand_name_accent'] ?? 'BIHAR')); @endphp
@section('title', 'Advertise With Us — '.$brandFull)

@section('content')
    <div class="max-w-[1600px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-12 border hairline-border bg-white dark:bg-[#121212] shadow-sm">
            <div class="lg:col-span-5 bg-[#121212] text-white p-8 sm:p-10 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="w-2.5 h-2.5 bg-amber-400"></span>
                        <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Brand Promotion</span>
                    </div>
                    <h1 class="font-editorial text-3xl font-bold leading-tight">Advertise With {{ $brandFull }}</h1>
                    <p class="mt-3 text-sm text-white/70 leading-relaxed">
                        बिहार और झारखंड के लाखों पाठकों तक अपने ब्रांड, कॉलेज, रियल एस्टेट या प्रोडक्ट का विज्ञापन पहुँचाएं।
                    </p>

                    <div class="mt-8 space-y-3 text-xs text-white/80">
                        <div class="p-3 border border-white/15 bg-white/5"><strong>Header Leaderboard Banner</strong> — High visibility across all pages</div>
                        <div class="p-3 border border-white/15 bg-white/5"><strong>Sidebar Display Slot</strong> — Desktop &amp; mobile homepage reach</div>
                        <div class="p-3 border border-white/15 bg-white/5"><strong>Sponsored Story / Video</strong> — Native editorial promotion</div>
                    </div>
                </div>
                <p class="mt-8 pt-4 border-t border-white/15 text-xs text-white/60">
                    Direct Ads Desk: {{ $siteSettings['contact_email'] ?? 'desk@firstbihar.test' }}
                </p>
            </div>

            <div class="lg:col-span-7 p-8 sm:p-10">
                <h2 class="font-editorial text-2xl font-bold mb-1">Request Ad Placement</h2>
                <p class="text-xs text-[#666666] dark:text-slate-400 mb-6">Fill in your campaign details and our advertising team will send rate cards.</p>

                <form action="{{ route('portal.advertise.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-[#666666] mb-1">Contact Name *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-3.5 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-[#666666] mb-1">Brand / Company Name *</label>
                            <input type="text" name="company_name" value="{{ old('company_name') }}" required class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-3.5 py-2.5 text-sm">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-[#666666] mb-1">Business Email *</label>
                            <input type="email" name="email" value="{{ old('email') }}" required class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-3.5 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-[#666666] mb-1">Phone Number *</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-3.5 py-2.5 text-sm">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-[#666666] mb-1">Preferred Ad Slot *</label>
                            <select name="ad_slot" class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-3.5 py-2.5 text-sm">
                                <option value="Header Banner">Header Leaderboard Banner</option>
                                <option value="Sidebar Top">Sidebar Top Box</option>
                                <option value="In-Article Banner">In-Article Native Banner</option>
                                <option value="Sponsored Story">Sponsored Article / PR</option>
                                <option value="Video / Live TV Sponsorship">Video / Live TV Sponsorship</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-[#666666] mb-1">Estimated Budget</label>
                            <input type="text" name="budget" value="{{ old('budget') }}" placeholder="e.g. ₹25,000 / month" class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-3.5 py-2.5 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-[#666666] mb-1">Campaign Details *</label>
                        <textarea name="message" rows="3" required placeholder="Duration, target districts, landing URL..." class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-3.5 py-2.5 text-sm">{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="px-6 py-3 bg-[#ce0f2e] hover:bg-[#a50c25] text-white text-xs font-bold uppercase tracking-widest cursor-pointer transition">
                        Submit Ad Request
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
