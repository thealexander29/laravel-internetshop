<tr>
    <td>{{ $title }}</td>
    @if ($value)
        <td>
            <a href="{{ route($route, $value->id) }}">
                [{{$value->id}}] {{ $value->title ?? $value->name }}
            </a>
        </td>
    @else
        <td>Не выбрано</td>
    @endif
</tr>
