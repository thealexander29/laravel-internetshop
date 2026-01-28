@php
    if (isset($valuesKeys)) {
        $preparedValuesKeys = [];
        foreach($valuesKeys as $valueKey) {
            $preparedValuesKeys[] = (string)$valueKey;
        }
        $valuesKeys = $preparedValuesKeys;
    }
@endphp
<div class="mb-3">
    <label for="{{ $name }}">{{ $placeholder ?? '' }}</label>
    <select name="{{ $name }}[]"
            class="form-select @error($name) is-invalid @enderror"
            id="{{ $name }}"
            multiple=""
    >
        @foreach($values as $key => $value)
            @php
                if (isset($valuesKeys)) {
                    $selected = in_array((string)$key, $valuesKeys, true);
                } else {
                    $selected = isset($entity) && ((string)old($name) === (string)$key || $entity->$name === $key);
                }
            @endphp
            <option {{ $selected ? 'selected' : '' }}
                    value="{{ $key }}"
            >{{ $value }}</option>
        @endforeach
    </select>
    @error($name)
        <p class="text-danger">{{ $message }}</p>
    @enderror
</div>
