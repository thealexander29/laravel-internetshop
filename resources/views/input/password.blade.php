<div class="mb-3">
    <input type="password"
           name="{{ $name }}"
           class="form-control @error($name) is-invalid @enderror"
           placeholder="{{ $placeholder ?? '' }}"
           value="{{ old($name) }}"
    >
    @error($name)
        <p class="text-danger">{{ $message }}</p>
    @enderror
</div>
