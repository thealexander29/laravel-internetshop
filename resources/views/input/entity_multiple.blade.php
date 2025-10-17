<div class="mb-3">
    <label>{{ $placeholder ?? '' }}</label>
    <select class="form-select" multiple="" name="{{ $name }}[]">
        @foreach($values as $value)
            <option value="{{ $value->id }}"
                {{ isset($entity) && $entity->$entitiesName->contains($value) ? ' selected' : '' }}
            >{{ $value->title }}</option>
        @endforeach
    </select>
    @error($name)
        <p class="text-danger">{{ $message }}</p>
    @enderror
</div>
