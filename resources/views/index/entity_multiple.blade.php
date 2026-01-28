@if($values)
    @foreach($values as $value)
        <div>
            <a href="{{ route($route, $value) }}">
                [{{$value->id}}] {{ $value }}
            </a>
        </div>
    @endforeach
@endif
