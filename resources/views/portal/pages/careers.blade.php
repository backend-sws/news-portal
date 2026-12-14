@extends('layouts.portal')

@php $brandFull = trim(($siteSettings['brand_name_primary'] ?? 'FIRST').' '.($siteSettings['brand_name_accent'] ?? 'BIHAR')); @endphp
@section('title', 'Careers & Job Openings — '.$brandFull)

@section('content')
    <div class="max-w-[1600px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-[#121212] text-white p-8 sm:p-10 mb-8 border-t-4 border-[#ce0f2e] flex flex-wrap items-center justify-between gap-6">
            <div class="max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Careers at {{ $brandFull }}</span>
                <h1 class="font-editorial text-3xl sm:text-4xl font-bold mt-2">हमारे न्यूज़रूम टीम का हिस्सा बनें</h1>
                <p class="mt-2 text-sm text-white/75">पत्रकारिता, वीडियो एडिटिंग, डिजिटल डेस्क, और ग्राउंड रिपोर्टिंग में करियर बनाने के लिए नीचे दिए गए पदों पर आवेदन करें।</p>
            </div>
            <a href="{{ route('auth.apply') }}" class="px-5 py-3 bg-[#ce0f2e] hover:bg-[#a50c25] text-white text-xs font-bold uppercase tracking-wider transition">
                Apply as District Reporter →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($jobs as $job)
                <article class="border hairline-border bg-white dark:bg-[#121212] p-6 flex flex-col justify-between shadow-xs">
                    <div>
                        <div class="flex items-center justify-between gap-2 text-xs mb-3">
                            <span class="px-2.5 py-1 bg-[#ce0f2e] text-white font-bold uppercase tracking-wider">{{ $job->department }}</span>
                            <span class="px-2.5 py-1 border hairline-border font-semibold">{{ $job->employment_type }}</span>
                        </div>
                        <h2 class="font-editorial text-xl font-bold text-[#121212] dark:text-white">{{ $job->title }}</h2>
                        <div class="mt-2 text-xs text-[#666666] dark:text-slate-400 space-y-1">
                            <p>📍 Location: <strong>{{ $job->location }}</strong></p>
                            @if($job->experience_required)
                                <p>💼 Experience: <strong>{{ $job->experience_required }}</strong></p>
                            @endif
                            @if($job->salary_range)
                                <p>💰 Package: <strong>{{ $job->salary_range }}</strong></p>
                            @endif
                        </div>
                        <p class="mt-4 text-sm text-slate-700 dark:text-slate-300 leading-relaxed">{{ $job->description }}</p>
                    </div>

                    @php
                        $jobApplyPayload = [
                            'title' => $job->title,
                            'action' => route('portal.careers.apply', $job),
                        ];
                    @endphp
                    <div class="mt-6 pt-4 border-t hairline-border flex items-center justify-between">
                        <span class="text-[11px] text-[#666666]">Posted {{ $job->created_at->diffForHumans() }}</span>
                        <button type="button" onclick='openJobApplyModal(@json($jobApplyPayload))'
                                class="px-4 py-2 bg-[#121212] hover:bg-[#ce0f2e] text-white text-xs font-bold uppercase tracking-wider transition cursor-pointer">
                            Apply Now →
                        </button>
                    </div>
                </article>
            @empty
                <div class="col-span-full border hairline-border p-12 text-center text-slate-500">
                    अभी कोई सक्रिय जॉब ओपनिंग नहीं है। रिपोर्टर के रूप में जुड़ने के लिए <a href="{{ route('auth.apply') }}" class="text-[#ce0f2e] font-bold underline">Apply Here</a>।
                </div>
            @endforelse
        </div>
    </div>

    <!-- Job Application Modal -->
    <div id="job-apply-modal" class="hidden fixed inset-0 z-50 bg-black/75 flex items-center justify-center p-4">
        <div class="bg-white dark:bg-[#121212] border hairline-border max-w-lg w-full shadow-2xl">
            <div class="px-5 py-4 bg-[#121212] text-white flex items-center justify-between">
                <div>
                    <p class="text-[10px] uppercase tracking-widest text-amber-400 font-bold">Job Application</p>
                    <h3 id="jam-title" class="font-editorial text-lg font-bold"></h3>
                </div>
                <button type="button" onclick="document.getElementById('job-apply-modal').classList.add('hidden')" class="text-lg font-bold cursor-pointer">✕</button>
            </div>
            <form id="job-apply-form" method="POST" class="p-6 space-y-3.5 text-sm">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Full Name *</label>
                        <input type="text" name="applicant_name" required class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Phone *</label>
                        <input type="text" name="phone" required class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Email *</label>
                        <input type="email" name="email" required class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">District / City</label>
                        <select name="district" class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-3 py-2 text-sm">
                            <x-district-options />
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Experience</label>
                        <input type="text" name="experience" placeholder="e.g. 2 Years" class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Resume / Portfolio URL</label>
                        <input type="url" name="resume_url" placeholder="https://drive.google.com/..." class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Why should we hire you?</label>
                    <textarea name="cover_note" rows="3" class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-3 py-2 text-sm"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('job-apply-modal').classList.add('hidden')" class="px-4 py-2 border hairline-border text-xs font-bold cursor-pointer">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-[#ce0f2e] text-white text-xs font-bold uppercase cursor-pointer">Submit Application</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openJobApplyModal(data) {
            document.getElementById('jam-title').textContent = data.title;
            document.getElementById('job-apply-form').action = data.action;
            document.getElementById('job-apply-modal').classList.remove('hidden');
        }
    </script>
@endsection
