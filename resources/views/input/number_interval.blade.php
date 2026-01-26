<div class="mb-3">
    <label for="{{ $name }}">{{ $placeholder ?? '' }}</label>
    <input type="number"
           id="{{ $name }}_0"
           name="{{ $name }}[0]"
           class="form-control @error($name[0]) is-invalid @enderror"
           placeholder="{{ $placeholder ? "{$placeholder} от" : '' }}"
           value="{{ old($name[0]) ?? $values[0] ?? '' }}"
           @if (isset($min))
               min="{{ $min }}"
           @endif
           @if (isset($max))
               max="{{ $max }}"
           @endif
    >
    <input type="number"
           id="{{ $name }}_1"
           name="{{ $name }}[1]"
           class="form-control @error($name[1]) is-invalid @enderror"
           placeholder="{{ $placeholder ? "{$placeholder} до" : '' }}"
           value="{{ old($name[1]) ?? $values[1] ?? '' }}"
           @if (isset($min))
               min="{{ $min }}"
           @endif
           @if (isset($max))
               max="{{ $max }}"
           @endif
    >
    @error($name)
        <p class="text-danger">{{ $message }}</p>
    @enderror
</div>
