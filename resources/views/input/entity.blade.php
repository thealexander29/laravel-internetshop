<div class="mb-3">
    <select class="form-select" name="{{ $name }}">
        <option value="" {{ empty($entity->$name) ? 'selected' : '' }}>{{ $placeholder ?? '' }}</option>
        @foreach($values as $value)
            <option value="{{ $value->id }}"
                {{ isset($entity) && $value->id === $entity->$name ? 'selected' : '' }}
            >{{ $value->title }}</option>
        @endforeach
    </select>
    @error($name)
        <p class="text-danger">{{ $message }}</p>
    @enderror
</div>
