@php
    if (isset($valuesIds)) {
        $preparedValuesIds = [];
        foreach($valuesIds as $valueId) {
            $preparedValuesIds[] = (int)$valueId;
        }
        $valuesIds = $preparedValuesIds;
    }
@endphp
<div class="mb-3">
    <label>{{ $placeholder ?? '' }}</label>
    <select class="form-select" multiple="" name="{{ $name }}[]">
        @foreach($values as $value)
            @php
                if (isset($valuesIds)) {
                    $selected = in_array($value->id, $valuesIds, true);
                } else {
                    $selected = isset($entity) && isset($entitiesName) && $entity->$entitiesName->contains($value);
                }
            @endphp
            <option value="{{ $value->id }}"
                {{ $selected ? ' selected' : '' }}
            >[{{ $value->id }}] {{ $value->title }}</option>
        @endforeach
    </select>
    @error($name)
        <p class="text-danger">{{ $message }}</p>
    @enderror
</div>
