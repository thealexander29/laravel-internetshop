@if ($value)
    @php
        $entityKey = $entityKey ?? 'id';
        $entityValue = $value->title ?? $value->name ?? $value->id;
    @endphp
    <a href="{{ route($route, $value->$entityKey) }}">
        <span data-{{ $field }}="{{ $entityValue }}">{{ $entityValue }}</span>
    </a>
@else
    Не выбрано
@endif
