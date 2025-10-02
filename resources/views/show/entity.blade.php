<tr>
    <td>{{ $title }}</td>
    @if ($value)
        <td>
            <a href="{{ route($route, $value->id) }}">
                {{ $value->title }}
            </a>
        </td>
    @else
        <td>Не выбрано</td>
    @endif
</tr>
