@if ($value)
    @php
        $entityKey = $entityKey ?? 'id';
    @endphp
    <a href="{{ route($route, $value->$entityKey) }}">
        {{ $value->title ?? $value->name ?? $value->id }}
    </a>
@else
    Не выбрано
@endif
