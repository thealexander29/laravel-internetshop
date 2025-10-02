@if ($value)
    <a href="{{ route($route, $value->id) }}">
        {{ $value->title }}
    </a>
@else
    Не выбрано
@endif
