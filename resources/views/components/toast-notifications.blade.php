@if(session('success') || session('error') || $errors->any())
    <div id="toast-stack" class="fixed bottom-5 right-4 sm:right-6 z-[100] w-[calc(100%-2rem)] max-w-sm space-y-3 pointer-events-none">
        @if(session('success'))
            <div data-toast
                 class="pointer-events-auto flex items-start gap-3 bg-white dark:bg-[#191919] text-[#121212] dark:text-white border border-emerald-500/40 border-l-4 border-l-emerald-600 shadow-2xl p-4 transition-all duration-300">
                <span class="w-6 h-6 rounded-full bg-emerald-100 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-300 flex items-center justify-center shrink-0 text-xs font-extrabold">✓</span>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-extrabold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">Success</p>
                    <p class="text-sm font-medium mt-0.5 leading-snug">{{ session('success') }}</p>
                </div>
                <button type="button" onclick="dismissToast(this.closest('[data-toast]'))"
                        class="text-slate-400 hover:text-slate-700 dark:hover:text-white text-base font-bold leading-none cursor-pointer">×</button>
            </div>
        @endif

        @if(session('error'))
            <div data-toast
                 class="pointer-events-auto flex items-start gap-3 bg-white dark:bg-[#191919] text-[#121212] dark:text-white border border-rose-500/40 border-l-4 border-l-[#ce0f2e] shadow-2xl p-4 transition-all duration-300">
                <span class="w-6 h-6 rounded-full bg-rose-100 dark:bg-rose-900/50 text-[#ce0f2e] flex items-center justify-center shrink-0 text-xs font-extrabold">!</span>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-extrabold uppercase tracking-wider text-[#ce0f2e]">Error</p>
                    <p class="text-sm font-medium mt-0.5 leading-snug">{{ session('error') }}</p>
                </div>
                <button type="button" onclick="dismissToast(this.closest('[data-toast]'))"
                        class="text-slate-400 hover:text-slate-700 dark:hover:text-white text-base font-bold leading-none cursor-pointer">×</button>
            </div>
        @endif

        @if($errors->any())
            <div data-toast
                 class="pointer-events-auto flex items-start gap-3 bg-white dark:bg-[#191919] text-[#121212] dark:text-white border border-rose-500/40 border-l-4 border-l-[#ce0f2e] shadow-2xl p-4 transition-all duration-300">
                <span class="w-6 h-6 rounded-full bg-rose-100 dark:bg-rose-900/50 text-[#ce0f2e] flex items-center justify-center shrink-0 text-xs font-extrabold">!</span>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-extrabold uppercase tracking-wider text-[#ce0f2e]">Action Required</p>
                    <ul class="text-xs font-medium mt-1 space-y-0.5 list-disc pl-4">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" onclick="dismissToast(this.closest('[data-toast]'))"
                        class="text-slate-400 hover:text-slate-700 dark:hover:text-white text-base font-bold leading-none cursor-pointer">×</button>
            </div>
        @endif
    </div>

    <script>
        function dismissToast(el) {
            if (!el) return;
            el.style.opacity = '0';
            el.style.transform = 'translateX(20px)';
            setTimeout(() => el.remove(), 280);
        }

        document.querySelectorAll('[data-toast]').forEach((toast, idx) => {
            let timer = setTimeout(() => dismissToast(toast), 5000 + (idx * 700));
            toast.addEventListener('mouseenter', () => clearTimeout(timer));
            toast.addEventListener('mouseleave', () => {
                timer = setTimeout(() => dismissToast(toast), 2500);
            });
        });
    </script>
@endif
