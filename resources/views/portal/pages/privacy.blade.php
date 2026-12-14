@extends('layouts.portal')

@php $brandFull = trim(($siteSettings['brand_name_primary'] ?? 'BHARAT').' '.($siteSettings['brand_name_accent'] ?? 'LIVE')); @endphp
@section('title', 'Privacy Policy — '.$brandFull)

@section('content')
    <div class="max-w-[1600px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="max-w-4xl mx-auto border hairline-border bg-white dark:bg-[#121212] p-6 sm:p-10 shadow-xs">
            <div class="flex items-center gap-2 mb-3">
                <span class="w-2.5 h-2.5 bg-[#ce0f2e]"></span>
                <span class="text-xs font-bold uppercase tracking-widest text-[#ce0f2e]">Legal &amp; Compliance</span>
            </div>
            <h1 class="font-editorial text-3xl sm:text-4xl font-bold mb-2">Privacy Policy</h1>
            <p class="text-xs text-[#666666] dark:text-slate-400 mb-8">Last updated: {{ now()->format('d F Y') }} • {{ $siteSettings['company_name'] ?? $brandFull }}</p>

            <div class="space-y-6 text-sm leading-relaxed text-slate-700 dark:text-slate-300">
                <section>
                    <h2 class="font-editorial text-xl font-bold text-[#121212] dark:text-white mb-2">1. Information We Collect</h2>
                    <p>{{ $siteSettings['company_name'] ?? $brandFull }} respects your privacy. We collect information voluntarily submitted through our Contact Us, Advertise With Us, Careers, Reader Comments, and Reporter Application forms (such as name, email, phone number, and district).</p>
                </section>
                <section>
                    <h2 class="font-editorial text-xl font-bold text-[#121212] dark:text-white mb-2">2. How We Use Information</h2>
                    <p>Submitted information is strictly used to respond to editorial or advertising inquiries, review job/reporter applications, moderate reader comments, and improve newsroom coverage across Bihar, Jharkhand, and national beats.</p>
                </section>
                <section>
                    <h2 class="font-editorial text-xl font-bold text-[#121212] dark:text-white mb-2">3. Cookies &amp; Analytics</h2>
                    <p>We use essential session cookies for theme preferences, poll voting integrity, and reading engagement analytics. We do not sell personal reader data to third parties.</p>
                </section>
                <section>
                    <h2 class="font-editorial text-xl font-bold text-[#121212] dark:text-white mb-2">4. Contact Privacy Officer</h2>
                    <p>For data removal or privacy questions, email us at <strong>{{ $siteSettings['contact_email'] ?? 'desk@bharatlive.test' }}</strong> or write to {{ $siteSettings['office_address'] ?? 'Patna, Bihar' }}.</p>
                </section>
            </div>
        </div>
    </div>
@endsection
