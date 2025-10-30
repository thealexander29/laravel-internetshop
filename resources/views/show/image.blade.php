<tr>
    <td>{{ $title }}</td>
    <td>
        @if($value)
            <img src="{{ asset("storage/{$value}") }}"
                 alt="{{ $alt ?? '' }}"
                 width="100px"
                 height="100px"
            >
        @endif
    </td>
</tr>
