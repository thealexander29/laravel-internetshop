@if($value)
    <img src="{{ asset("storage/{$value}") }}"
         alt="{{ $alt ?? '' }}"
         width="100px"
    >
@endif
