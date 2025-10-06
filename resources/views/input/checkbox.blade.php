<div class="mb-3">
    <div class="form-check">
        <input class="form-check-input"
               type="checkbox"
               name="{{ $name }}"
               id="{{ $name }}"
               value="1"
               {{ isset($entity) && (empty($value) === false || $entity->$name) ? 'checked' : '' }}
        >
        <label class="form-check-label" for="{{ $name }}">
            {{ $placeholder ?? '' }}
        </label>
    </div>
    @error($name)
        <p class="text-danger">{{ $message }}</p>
    @enderror
</div>
