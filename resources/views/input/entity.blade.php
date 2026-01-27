<div class="mb-3">
    <label for="{{ $name }}">{{ $placeholder ?? '' }}</label>
    <select class="form-select"
            id="{{ $name }}"
            name="{{ $name }}"
    >
        <option value="" {{ empty($entity->$name) ? 'selected' : '' }}>{{ $placeholder ?? '' }}</option>
        @foreach($values as $value)
            <option value="{{ $value->id }}"
                {{ isset($entity) && $value->id === $entity->$name ? 'selected' : '' }}
            >[{{ $value->id }}] {{ $value->title }}</option>
        @endforeach
    </select>
    @error($name)
        <p class="text-danger">{{ $message }}</p>
    @enderror
</div>
