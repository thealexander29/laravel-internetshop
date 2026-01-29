@if($values)
    @foreach($values as $value)
        <div>
            <a href="{{ route($route, $value) }}" target="_blank">
                [{{ $value->id }}] {{ $value }}
            </a>
        </div>
    @endforeach
@endif
