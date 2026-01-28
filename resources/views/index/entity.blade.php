@if ($value)
    <a href="{{ route($route, $value->id) }}">
        [{{$value->id}}] {{ $value->title ?? $value->name }}
    </a>
@else
    Не выбрано
@endif
