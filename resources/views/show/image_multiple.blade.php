<tr>
    <td>{{ $title }}</td>
    <td>
        @if($values)
            @foreach($values as $value)
                <img src="{{ asset("storage/{$value->file_path}") }}"
                     alt="{{ $alt ?? '' }}"
                     width="100px"
                >
            @endforeach
        @endif
    </td>
</tr>
