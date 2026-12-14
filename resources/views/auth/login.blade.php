@extends('layouts.portal')

@php $brandFull = trim(($siteSettings['brand_name_primary'] ?? 'BHARAT').' '.($siteSettings['brand_name_accent'] ?? 'LIVE')); @endphp
@section('title', 'Newsroom Login — '.$brandFull)

@section('content')
    <div class="max-w-[1600px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-12 border hairline-border bg-white dark:bg-[#121212] shadow-sm">
            <!-- Left Editorial Info Panel -->
            <div class="lg:col-span-5 bg-[#121212] text-white p-8 sm:p-10 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-white/10">
                <div>
                    <div class="flex items-center gap-2 mb-6">
                        <span class="w-2.5 h-2.5 bg-[#ce0f2e]"></span>
                        <span class="text-xs font-bold uppercase tracking-widest text-amber-400">BHARAT LIVE NEWSROOM</span>
                    </div>
                    <h1 class="font-editorial text-3xl sm:text-4xl font-bold leading-tight">
                        संपादकीय एवं रिपोर्टर डेस्क में आपका स्वागत है।
                    </h1>
                    <p class="mt-4 text-sm text-white/70 leading-relaxed">
                        अपनी खबरें लिखने, ग्राउंड रिपोर्ट सबमिट करने, वेब स्टोरीज प्रकाशित करने और न्यूज़रूम एनालिटिक्स देखने के लिए लॉगिन करें।
                    </p>

                    <div class="mt-8 space-y-3 text-xs text-white/80">
                        <div class="flex items-start gap-2.5">
                            <span class="text-[#ce0f2e] font-bold">✓</span>
                            <span>CKEditor 5 रिच मीडिया एडिटर और लाइव इमेज अपलोड</span>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <span class="text-[#ce0f2e] font-bold">✓</span>
                            <span>Admin एवं Editor अप्रूवल वर्कफ़्लो और रीयल-टाइम स्टेटस</span>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <span class="text-[#ce0f2e] font-bold">✓</span>
                            <span>ज़िलावार कवरेज और ट्रेंडिंग न्यूज़ परफ़ॉर्मेंस डैशबोर्ड</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Demo Credentials Helper -->
                <div class="mt-10 pt-6 border-t border-white/15 text-xs">
                    <p class="font-bold uppercase tracking-wider text-white/50 mb-3">Quick Demo Accounts (Pass: <code class="text-amber-300">password</code>)</p>
                    <div class="grid grid-cols-1 gap-2">
                        <button type="button" onclick="fillLogin('admin@bharatlive.test')"
                                class="text-left px-3 py-2 border border-white/15 bg-white/5 hover:border-[#ce0f2e] transition cursor-pointer flex items-center justify-between">
                            <span><strong>Admin:</strong> admin@bharatlive.test</span>
                            <span class="text-amber-400 font-semibold">Fill →</span>
                        </button>
                        <button type="button" onclick="fillLogin('editor@bharatlive.test')"
                                class="text-left px-3 py-2 border border-white/15 bg-white/5 hover:border-[#ce0f2e] transition cursor-pointer flex items-center justify-between">
                            <span><strong>Editor:</strong> editor@bharatlive.test</span>
                            <span class="text-amber-400 font-semibold">Fill →</span>
                        </button>
                        <button type="button" onclick="fillLogin('author@bharatlive.test')"
                                class="text-left px-3 py-2 border border-white/15 bg-white/5 hover:border-[#ce0f2e] transition cursor-pointer flex items-center justify-between">
                            <span><strong>Author:</strong> author@bharatlive.test</span>
                            <span class="text-amber-400 font-semibold">Fill →</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Right Login Form -->
            <div class="lg:col-span-7 p-8 sm:p-12 flex flex-col justify-center">
                <div class="mb-7">
                    <span class="text-xs font-bold uppercase tracking-widest text-[#ce0f2e]">Staff Sign In</span>
                    <h2 class="font-editorial text-2xl sm:text-3xl font-bold mt-1">Sign In to Your Account</h2>
                    <p class="text-sm text-[#666666] dark:text-slate-400 mt-1">Enter your approved newsroom email and password below.</p>
                </div>

                @if(session('error'))
                    <div class="mb-5 border-l-4 border-[#ce0f2e] bg-rose-50 dark:bg-rose-950/40 px-4 py-3 text-sm text-rose-800 dark:text-rose-200">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('auth.login.attempt') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label for="login-email" class="block text-xs font-bold uppercase tracking-wider text-[#666666] dark:text-slate-300 mb-2">
                            Email Address *
                        </label>
                        <input type="email" id="login-email" name="email" value="{{ old('email') }}" required autofocus
                               placeholder="reporter@bharatlive.test"
                               class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-4 py-3 text-sm focus:border-[#ce0f2e] focus:bg-white dark:focus:bg-[#121212] focus:outline-none">
                        @error('email') <p class="text-xs text-[#ce0f2e] font-medium mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="login-password" class="block text-xs font-bold uppercase tracking-wider text-[#666666] dark:text-slate-300">
                                Password *
                            </label>
                            <button type="button" onclick="togglePasswordVisibility('login-password', this)"
                                    class="text-xs font-semibold text-[#ce0f2e] hover:underline cursor-pointer">
                                Show Password
                            </button>
                        </div>
                        <input type="password" id="login-password" name="password" required placeholder="••••••••"
                               class="w-full border hairline-border bg-[#f7f7f7] dark:bg-[#191919] px-4 py-3 text-sm focus:border-[#ce0f2e] focus:bg-white dark:focus:bg-[#121212] focus:outline-none">
                        @error('password') <p class="text-xs text-[#ce0f2e] font-medium mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 text-sm pt-1">
                        <label class="inline-flex items-center gap-2 text-[#666666] dark:text-slate-300 cursor-pointer">
                            <input type="checkbox" name="remember" value="1" class="accent-[#ce0f2e]">
                            <span>Keep me signed in</span>
                        </label>
                        <a href="{{ route('auth.apply') }}" class="text-[#ce0f2e] font-bold hover:underline">
                            New Reporter? Apply Here →
                        </a>
                    </div>

                    <button type="submit"
                            class="w-full bg-[#ce0f2e] hover:bg-[#a50c25] text-white py-3.5 text-xs font-bold uppercase tracking-widest transition cursor-pointer">
                        Sign In to Newsroom Desk
                    </button>
                </form>

                <div class="mt-8 pt-6 border-t hairline-border flex flex-wrap items-center justify-between gap-2 text-xs text-[#666666] dark:text-slate-400">
                    <span>Want to join our district reporting team?</span>
                    <a href="{{ route('auth.apply') }}" class="px-4 py-2 border hairline-border font-bold text-[#121212] dark:text-white hover:border-[#ce0f2e] hover:text-[#ce0f2e] transition">
                        रिपोर्टर के रूप में आवेदन करें
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function fillLogin(email) {
            document.getElementById('login-email').value = email;
            document.getElementById('login-password').value = 'password';
        }

        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = 'Hide Password';
            } else {
                input.type = 'password';
                btn.textContent = 'Show Password';
            }
        }
    </script>
@endsection
