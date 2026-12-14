@extends('layouts.portal')

@php $brandFull = trim(($siteSettings['brand_name_primary'] ?? 'BHARAT').' '.($siteSettings['brand_name_accent'] ?? 'LIVE')); @endphp
@section('title', 'Apply as Reporter / Author — '.$brandFull)

@section('content')
    <div class="max-w-[1600px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 border hairline-border bg-white dark:bg-[#121212] shadow-sm">
            <!-- Left Editorial Onboarding Info -->
            <div class="lg:col-span-5 bg-[#121212] text-white p-8 sm:p-10 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-white/10">
                <div>
                    <div class="flex items-center gap-2 mb-6">
                        <span class="w-2.5 h-2.5 bg-[#ce0f2e]"></span>
                        <span class="text-xs font-bold uppercase tracking-widest text-amber-400">JOURNALISM CAREERS</span>
                    </div>
                    <h1 class="font-editorial text-3xl sm:text-4xl font-bold leading-tight">
                        Bharat Live के साथ जुड़कर अपने ज़िले की आवाज़ बनें।
                    </h1>
                    <p class="mt-4 text-sm text-white/70 leading-relaxed">
                        बिहार और झारखंड के हर प्रखंड और ज़िले से निष्पक्ष पत्रकारिता करने वाले रिपोर्टर्स व लेखकों का स्वागत है।
                    </p>

                    <!-- Approval Process Steps -->
                    <div class="mt-8 space-y-5 border-t border-white/15 pt-6">
                        <h2 class="text-xs font-bold uppercase tracking-widest text-white/50">Onboarding Process</h2>
                        <div class="flex items-start gap-3.5">
                            <span class="w-7 h-7 bg-[#ce0f2e] text-white text-xs font-extrabold flex items-center justify-center shrink-0">01</span>
                            <div>
                                <p class="text-sm font-bold">Submit Application</p>
                                <p class="text-xs text-white/65 mt-0.5">अपना ज़िला, पत्रकारिता अनुभव और संपर्क विवरण भरें।</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3.5">
                            <span class="w-7 h-7 bg-white/10 border border-white/20 text-amber-400 text-xs font-extrabold flex items-center justify-center shrink-0">02</span>
                            <div>
                                <p class="text-sm font-bold">Admin Editorial Verification</p>
                                <p class="text-xs text-white/65 mt-0.5">चीफ एडमिन आपके प्रोफ़ाइल की समीक्षा कर अकाउंट को अप्रूव करेंगे।</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3.5">
                            <span class="w-7 h-7 bg-white/10 border border-white/20 text-emerald-400 text-xs font-extrabold flex items-center justify-center shrink-0">03</span>
                            <div>
                                <p class="text-sm font-bold">Publish Stories via Author Desk</p>
                                <p class="text-xs text-white/65 mt-0.5">अप्रूवल के बाद लॉगिन कर सीधे अपनी खबरें और वीडियो रिपोर्ट भेजें।</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-10 pt-6 border-t border-white/15 text-xs text-white/70 flex items-center justify-between">
                    <span>Already an approved reporter?</span>
                    <a href="{{ route('auth.login') }}" class="text-amber-400 font-bold hover:underline">Sign In →</a>
                </div>
            </div>

            <!-- Right Application Form -->
            <div class="lg:col-span-7 p-8 sm:p-10">
                <div class="mb-6">
                    <span class="text-xs font-bold uppercase tracking-widest text-[#ce0f2e]">Reporter Registration</span>
                    <h2 class="font-editorial text-2xl sm:text-3xl font-bold mt-1">Apply as Author / Reporter</h2>
                    <p class="text-sm text-[#666666] dark:text-slate-400 mt-1">Your account will be activated once reviewed and approved by the Admin.</p>
                </div>

                <form action="{{ route('auth.register.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-[#666666] dark:text-slate-300 mb-1.5">Full Name *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. राकेश कुमार"
                                   class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-3.5 py-2.5 text-sm focus:border-[#ce0f2e] focus:bg-white dark:focus:bg-[#121212] focus:outline-none">
                            @error('name') <p class="text-xs text-[#ce0f2e] mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-[#666666] dark:text-slate-300 mb-1.5">Mobile Number *</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="+91 9876543210"
                                   class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-3.5 py-2.5 text-sm focus:border-[#ce0f2e] focus:bg-white dark:focus:bg-[#121212] focus:outline-none">
                            @error('phone') <p class="text-xs text-[#ce0f2e] mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#666666] dark:text-slate-300 mb-1.5">Email Address *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="name@example.com"
                               class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-3.5 py-2.5 text-sm focus:border-[#ce0f2e] focus:bg-white dark:focus:bg-[#121212] focus:outline-none">
                        @error('email') <p class="text-xs text-[#ce0f2e] mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-[#666666] dark:text-slate-300 mb-1.5">District Beat *</label>
                            <select name="district" class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-3 py-2.5 text-sm focus:border-[#ce0f2e] focus:outline-none">
                                <x-district-options :selected="old('district', 'पटना')" />
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-[#666666] dark:text-slate-300 mb-1.5">Preferred Role</label>
                            <input type="text" name="designation" value="{{ old('designation', 'District Reporter') }}"
                                   class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-3.5 py-2.5 text-sm focus:border-[#ce0f2e] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-[#666666] dark:text-slate-300 mb-1.5">Experience</label>
                            <input type="text" name="experience" value="{{ old('experience') }}" placeholder="e.g. 3 Years"
                                   class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-3.5 py-2.5 text-sm focus:border-[#ce0f2e] focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#666666] dark:text-slate-300 mb-1.5">Journalism Bio &amp; Past Work</label>
                        <textarea name="bio" rows="3" placeholder="अपने पूर्व समाचार अनुभव, बीट और क्षेत्र के बारे में संक्षिप्त जानकारी लिखें..."
                                  class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-3.5 py-2.5 text-sm focus:border-[#ce0f2e] focus:bg-white dark:focus:bg-[#121212] focus:outline-none">{{ old('bio') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-[#666666] dark:text-slate-300 mb-1.5">Create Password *</label>
                            <input type="password" name="password" required placeholder="Minimum 8 characters"
                                   class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-3.5 py-2.5 text-sm focus:border-[#ce0f2e] focus:outline-none">
                            @error('password') <p class="text-xs text-[#ce0f2e] mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-[#666666] dark:text-slate-300 mb-1.5">Confirm Password *</label>
                            <input type="password" name="password_confirmation" required placeholder="Re-enter password"
                                   class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-3.5 py-2.5 text-sm focus:border-[#ce0f2e] focus:outline-none">
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full bg-[#ce0f2e] hover:bg-[#a50c25] text-white py-3.5 text-xs font-bold uppercase tracking-widest transition cursor-pointer">
                        Submit Application for Admin Approval
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
