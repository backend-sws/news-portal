@props(['cards' => []])

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @foreach($cards as $card)
        <div class="bg-white border hairline-border border-t-4 {{ $card['border'] ?? 'border-t-[#121212]' }} p-4 shadow-xs">
            <p class="text-[11px] font-bold uppercase tracking-wider {{ $card['labelColor'] ?? 'text-[#666666]' }}">
                {{ $card['label'] }}
            </p>
            <p class="font-editorial text-3xl font-extrabold {{ $card['valueColor'] ?? 'text-[#121212]' }} mt-1">
                {{ number_format((int) $card['value']) }}
            </p>
            @if(! empty($card['hint']))
                <p class="text-[11px] text-slate-400 mt-1">{{ $card['hint'] }}</p>
            @endif
        </div>
    @endforeach
</div>
