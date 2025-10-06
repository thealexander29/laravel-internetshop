<div class="mb-3">
    <input type="text"
           name="{{ $name }}"
           class="form-control @error($name) is-invalid @enderror"
           placeholder="{{ $placeholder ?? '' }}"
           value="{{ old($name) ?? $value ?? $entity->$name ?? '' }}"
           {{ $disabled ?? '' }}
    >
    @error($name)
        <p class="text-danger">{{ $message }}</p>
    @enderror
</div>
