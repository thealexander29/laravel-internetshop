<tr>
    <td>{{ $title }}</td>
    <td>
        @if($values)
            @foreach($values as $value)
                <div>
                    <a href="{{ route($route, $value->id) }}" target="_blank">
                        [{{ $value->id }}] {{ $value->title ?? $value->name }}
                    </a>
                </div>
            @endforeach
        @endif
    </td>
</tr>
