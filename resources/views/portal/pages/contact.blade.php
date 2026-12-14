@extends('layouts.portal')

@php $brandFull = trim(($siteSettings['brand_name_primary'] ?? 'FIRST').' '.($siteSettings['brand_name_accent'] ?? 'BIHAR')); @endphp
@section('title', 'Contact Us — '.$brandFull)

@section('content')
    <div class="max-w-[1600px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-12 border hairline-border bg-white dark:bg-[#121212] shadow-sm">
            <div class="lg:col-span-5 bg-[#121212] text-white p-8 sm:p-10 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="w-2.5 h-2.5 bg-[#ce0f2e]"></span>
                        <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Newsroom Contact</span>
                    </div>
                    <h1 class="font-editorial text-3xl font-bold leading-tight">संपर्क करें • Contact Us</h1>
                    <p class="mt-3 text-sm text-white/70 leading-relaxed">
                        खबरों से जुड़ा सुझाव, शिकायत, प्रेस रिलीज़ या संपादकीय सहायता के लिए हमारी टीम से सीधे संपर्क करें।
                    </p>

                    <div class="mt-8 space-y-4 text-sm text-white/85">
                        <div>
                            <span class="text-[11px] uppercase tracking-wider text-white/50 block">Company</span>
                            <strong>{{ $siteSettings['company_name'] ?? $brandFull }}</strong>
                        </div>
                        <div>
                            <span class="text-[11px] uppercase tracking-wider text-white/50 block">Head Office</span>
                            <span>{{ $siteSettings['office_address'] ?? 'बोरिंग रोड, पटना, बिहार' }}</span>
                        </div>
                        <div>
                            <span class="text-[11px] uppercase tracking-wider text-white/50 block">Email &amp; Phone</span>
                            <span>{{ $siteSettings['contact_email'] ?? 'desk@firstbihar.test' }}</span><br>
                            <span>{{ $siteSettings['contact_phone'] ?? '+91 98350 00112' }}</span>
                        </div>
                    </div>
                </div>
                <div class="mt-8 pt-5 border-t border-white/15 text-xs">
                    <a href="{{ route('portal.advertise') }}" class="text-amber-400 font-bold hover:underline">विज्ञापन देने के लिए यहाँ क्लिक करें →</a>
                </div>
            </div>

            <div class="lg:col-span-7 p-8 sm:p-10">
                <h2 class="font-editorial text-2xl font-bold mb-1">Send a Message</h2>
                <p class="text-xs text-[#666666] dark:text-slate-400 mb-6">Your message goes directly to our Admin Newsroom Desk.</p>

                <form action="{{ route('portal.contact.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-[#666666] mb-1">Your Name *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-3.5 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-[#666666] mb-1">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-3.5 py-2.5 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-[#666666] mb-1">Email *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-[#666666] mb-1">Subject *</label>
                        <input type="text" name="subject" value="{{ old('subject') }}" required placeholder="News tip / Feedback / Support" class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-[#666666] mb-1">Message *</label>
                        <textarea name="message" rows="4" required class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-3.5 py-2.5 text-sm">{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="px-6 py-3 bg-[#ce0f2e] hover:bg-[#a50c25] text-white text-xs font-bold uppercase tracking-widest cursor-pointer transition">
                        Submit Message
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
