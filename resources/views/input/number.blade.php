<div class="mb-3">
    <input type="number"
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
