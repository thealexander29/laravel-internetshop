<div class="mb-3">
    <label for="{{ $name }}">{{ $placeholder ?? '' }}</label>
    <input type="password"
           id="{{ $name }}"
           name="{{ $name }}"
           class="form-control @error($name) is-invalid @enderror"
           placeholder="{{ $placeholder ?? '' }}"
           value="{{ old($name) }}"
    >
    @error($name)
        <p class="text-danger">{{ $message }}</p>
    @enderror
</div>
