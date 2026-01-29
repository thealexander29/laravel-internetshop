<tr>
    <td>{{ $title }}</td>
    @if ($value)
        <td>
            @if ($route)
                <a href="{{ route($route, $query ?? []) }}" target="_blank">
                    {{ $value }}
                </a>
            @elseif ($url)
                <a href="{{ $url }}" target="_blank">
                    {{ $value }}
                </a>
            @endif
        </td>
    @else
        <td></td>
    @endif
</tr>
