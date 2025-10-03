@if($values)
    @foreach($values as $value)
        <div>
            <a href="{{ route($route, $value) }}">
                {{ $value }}
            </a>
        </div>
    @endforeach
@endif
