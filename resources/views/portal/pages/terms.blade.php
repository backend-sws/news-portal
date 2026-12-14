@extends('layouts.portal')

@php $brandFull = trim(($siteSettings['brand_name_primary'] ?? 'BHARAT').' '.($siteSettings['brand_name_accent'] ?? 'LIVE')); @endphp
@section('title', 'Terms & Conditions — '.$brandFull)

@section('content')
    <div class="max-w-[1600px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="max-w-4xl mx-auto border hairline-border bg-white dark:bg-[#121212] p-6 sm:p-10 shadow-xs">
            <div class="flex items-center gap-2 mb-3">
                <span class="w-2.5 h-2.5 bg-[#ce0f2e]"></span>
                <span class="text-xs font-bold uppercase tracking-widest text-[#ce0f2e]">Terms of Use</span>
            </div>
            <h1 class="font-editorial text-3xl sm:text-4xl font-bold mb-2">Terms &amp; Conditions</h1>
            <p class="text-xs text-[#666666] dark:text-slate-400 mb-8">Last updated: {{ now()->format('d F Y') }} • {{ $siteSettings['company_name'] ?? $brandFull }}</p>

            <div class="space-y-6 text-sm leading-relaxed text-slate-700 dark:text-slate-300">
                <section>
                    <h2 class="font-editorial text-xl font-bold text-[#121212] dark:text-white mb-2">1. Acceptance of Terms</h2>
                    <p>By accessing {{ $brandFull }}, you agree to comply with these Terms &amp; Conditions and all applicable Indian digital media laws.</p>
                </section>
                <section>
                    <h2 class="font-editorial text-xl font-bold text-[#121212] dark:text-white mb-2">2. Editorial Content &amp; Intellectual Property</h2>
                    <p>All articles, audio reports, videos, web stories, and photographs published on this portal are protected copyright properties of {{ $siteSettings['company_name'] ?? $brandFull }} unless explicitly credited otherwise. Unauthorized commercial reproduction is prohibited.</p>
                </section>
                <section>
                    <h2 class="font-editorial text-xl font-bold text-[#121212] dark:text-white mb-2">3. Reader Comments &amp; Submissions</h2>
                    <p>Reader comments are moderated prior to publication. Abusive, defamatory, or unlawful content will be removed without prior notice.</p>
                </section>
                <section>
                    <h2 class="font-editorial text-xl font-bold text-[#121212] dark:text-white mb-2">4. Jurisdiction</h2>
                    <p>Any legal disputes arising from portal usage shall fall under the exclusive jurisdiction of the courts in Patna, Bihar.</p>
                </section>
            </div>
        </div>
    </div>
@endsection
