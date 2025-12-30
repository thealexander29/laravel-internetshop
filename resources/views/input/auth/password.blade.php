<div class="input-group mb-3">
    <input  id="{{ $name }}"
            type="password"
            class="form-control @error($name) is-invalid @enderror"
            name="{{ $name }}"
            required
            autocomplete="current-{{ $name }}"
            placeholder="{{ $placeholder ?? '' }}"
    />
    <div class="input-group-text">
        <span class="bi bi-lock-fill"></span>
    </div>
    @error($name)
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
</div>
