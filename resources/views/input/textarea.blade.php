<div class="mb-3">
    <textarea name="{{ $name }}"
              class="form-control @error($name) is-invalid @enderror"
              placeholder="{{ $placeholder ?? '' }}"
    >{{ old($name) ?? $value ?? $entity->$name ?? '' }}</textarea>
    @error($name)
        <p class="text-danger">{{ $message }}</p>
    @enderror
</div>
