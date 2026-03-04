@if ($value)
    @php
        $entityValue = $value->title ?? $value->name;
    @endphp
    <a href="{{ route($route, $value->id) }}" target="_blank">
        <span data-{{ $field }}="{{ $entityValue }}">[{{ $value->id }}] {{ $entityValue }}</span>
    </a>
@else
    Не выбрано
@endif
