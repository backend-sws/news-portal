@if(session()->has('impersonator_id') && auth()->check())
    <div class="bg-amber-400 text-[#121212] border-b border-amber-500 px-4 sm:px-6 py-2 text-xs font-bold flex flex-wrap items-center justify-between gap-2 shrink-0 z-50">
        <div class="flex items-center gap-2">
            <span class="px-2 py-0.5 bg-[#121212] text-amber-300 uppercase tracking-wider text-[10px]">Impersonation Mode</span>
            <span>Viewing as <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->role->label() }})</span>
        </div>
        <form action="{{ route('panel.impersonate.leave') }}" method="POST">
            @csrf
            <button type="submit" class="px-3 py-1 bg-[#ce0f2e] hover:bg-[#a50c25] text-white text-xs font-bold uppercase tracking-wider cursor-pointer transition">
                ← Exit &amp; Return to Admin
            </button>
        </form>
    </div>
@endif
