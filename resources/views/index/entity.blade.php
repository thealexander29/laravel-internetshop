@if ($value)
    <a href="{{ route($route, $value->id) }}" target="_blank">
        [{{ $value->id }}] {{ $value->title ?? $value->name }}
    </a>
@else
    Не выбрано
@endif
