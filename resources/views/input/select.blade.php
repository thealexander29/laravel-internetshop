<div class="mb-3">
    <label for="{{ $name }}">{{ $placeholder ?? '' }}</label>
    <select name="{{ $name }}"
            class="custom-select form-control-border @error($name) is-invalid @enderror"
            id="{{ $name }}"
    >
        <option value="" selected>{{ $placeholder ?? '' }}</option>
        @foreach($values as $key => $value)
            <option {{ isset($entity) && ((string)old($name) === (string)$key || $entity->$name === $key) ? 'selected' : '' }}
                    value="{{ $key }}"
            >{{ $value }}</option>
        @endforeach
    </select>
    @error($name)
        <p class="text-danger">{{ $message }}</p>
    @enderror
</div>
