<div class="mb-3">
    <div class="input-group">
        <input type="file"
               class="form-control @error($name) is-invalid @enderror"
               id="{{ $name }}"
               name="{{ $name }}"
               value="{{ old($name) }}"
        >
        <label class="input-group-text" for="{{ $name }}">{{ $placeholder ?? '' }}</label>
    </div>
    @error($name)
        <p class="text-danger">{{ $message }}</p>
    @enderror
</div>
