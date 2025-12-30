<div class="col-8">
    <div class="form-check">
        <input class="form-check-input"
               type="checkbox"
               name="{{ $name }}"
               id="{{ $name }}"
               {{ old($name) ? 'checked' : '' }}
        />
        <label class="form-check-label" for="{{ $name }}">
            {{ $placeholder ?? '' }}
        </label>
    </div>
    @error($name)
        <p class="text-danger">{{ $message }}</p>
    @enderror
</div>
