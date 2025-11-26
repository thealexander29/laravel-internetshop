<tr>
    <td>{{ $title }}</td>
    <td>
        @if($value)
            <img src="{{ asset("storage/{$value}") }}"
                 alt="{{ $alt ?? '' }}"
                 width="{{ $width ?? 100 }}px"
                 height="{{ $height ?? 100 }}px"
            >
        @endif
    </td>
</tr>
