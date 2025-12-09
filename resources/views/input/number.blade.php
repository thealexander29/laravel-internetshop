<div class="mb-3">
    <label for="{{ $name }}">{{ $placeholder ?? '' }}</label>
    <input type="number"
           id="{{ $name }}"
           name="{{ $name }}"
           class="form-control @error($name) is-invalid @enderror"
           placeholder="{{ $placeholder ?? '' }}"
           value="{{ old($name) ?? $value ?? $entity->$name ?? '' }}"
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
