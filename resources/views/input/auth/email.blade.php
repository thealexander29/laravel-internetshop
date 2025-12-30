<div class="input-group mb-3">
    <input id="{{ $name }}"
           type="email"
           class="form-control @error($name) is-invalid @enderror"
           name="{{ $name }}"
           value="{{ old($name) }}"
           required
           autocomplete="{{ $name }}"
           autofocus
           placeholder="{{ $placeholder ?? '' }}"
    />
    <div class="input-group-text">
        <span class="bi bi-envelope"></span>
    </div>
    @error($name)
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
</div>
