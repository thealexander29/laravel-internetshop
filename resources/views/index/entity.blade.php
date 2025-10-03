@if ($value)
    <a href="{{ route($route, $value) }}">
        {{ $value }}
    </a>
@else
    Не выбрано
@endif
