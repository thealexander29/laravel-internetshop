<div class="mb-3">
    <label for="{{ $name }}">{{ $placeholder ?? '' }}</label>
    <input type="date"
           id="{{ $name }}_0"
           name="{{ $name }}[0]"
           class="form-control @error($name[0]) is-invalid @enderror"
           value="{{ old($name[0]) ?? $values[0] ?? '' }}"
    >
    <input type="date"
           id="{{ $name }}_1"
           name="{{ $name }}[1]"
           class="form-control @error($name[1]) is-invalid @enderror"
           value="{{ old($name[1]) ?? $values[1] ?? '' }}"
    >
    @error($name)
        <p class="text-danger">{{ $message }}</p>
    @enderror
</div>
