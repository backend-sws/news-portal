@props(['selected' => null, 'placeholder' => null])

@if($placeholder)
    <option value="">{{ $placeholder }}</option>
@endif

@foreach($statesWithDistricts ?? [] as $stateGroup)
    @if(! empty($stateGroup['districts']))
        <optgroup label="{{ $stateGroup['name'] }} ({{ count($stateGroup['districts']) }})">
            @foreach($stateGroup['districts'] as $distName)
                <option value="{{ $distName }}" @selected((string) $selected === (string) $distName)>{{ $distName }}</option>
            @endforeach
        </optgroup>
    @endif
@endforeach
