@if($values)
    @foreach($values as $value)
        <img src="{{ asset("storage/{$value->file_path}") }}"
             alt="{{ $alt ?? '' }}"
             width="{{ $width ?? 100 }}px"
             height="{{ $height ?? 100 }}px"
        >
    @endforeach
@endif
