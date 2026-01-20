<div class="mb-3">
    @php
        $storagePath = (new \App\Services\BaseService())->getStoragePath();
    @endphp
    @if(empty($entity) === false && empty($entity->$name) === false)
        <div>
            @switch($type)
                @case('image')
                    <img src="{{ asset("{$storagePath}{$entity->$name}") }}"
                         alt="{{ $entity->$name }}"
                         width="{{ $width ?? 100 }}px"
                         height="{{ $height ?? 100 }}px"
                    >
                    @break
                @default
                    <a href="{{ asset("{$storagePath}{$entity->$name}") }}">{{ $entity->$name }}</a>
            @endswitch
        </div>
        <div class="form-check">
            <input class="form-check-input"
                   type="checkbox"
                   name="{{ $name }}_clear"
                   id="{{ $name }}-clear"
                   value="1"
            >
            <label class="form-check-label" for="{{ $name }}-clear">
                Удалить
            </label>
        </div>
    @endif
    <div class="input-group">
        <input type="file"
               class="form-control @error($name) is-invalid @enderror"
               id="{{ $name }}"
               name="{{ $name }}"
               value="{{ old($name) }}"
               accept="{{ $type }}/*"
        >
        <label class="input-group-text" for="{{ $name }}">{{ $placeholder ?? '' }}</label>
    </div>
    @error($name)
        <p class="text-danger">{{ $message }}</p>
    @enderror
</div>
