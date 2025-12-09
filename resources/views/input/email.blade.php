<div class="mb-3">
    <label for="{{ $name }}">{{ $placeholder ?? '' }}</label>
    <input type="email"
           id="{{ $name }}"
           name="{{ $name }}"
           class="form-control @error($name) is-invalid @enderror"
           placeholder="{{ $placeholder ?? '' }}"
           value="{{ old($name) ?? $value ?? $entity->$name ?? '' }}"
    >
    @error($name)
        <p class="text-danger">{{ $message }}</p>
    @enderror
</div>
