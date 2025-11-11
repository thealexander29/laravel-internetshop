@if ($value)
    <a href="{{ route($route, $value->id) }}">
        {{ $value->title ?? $value->name ?? $value->id }}
    </a>
@else
    Не выбрано
@endif
