<div class="mb-3">
    @php
        $storagePath = (new \App\Services\BaseService())->getStoragePath();
    @endphp
    @if(empty($values) === false && $values->isNotEmpty())
        <div class="d-flex flex-row bd-highlight">
            @foreach($values as $key => $value)
                <div class="p-2 bd-highlight">
                    @switch($type)
                        @case('image')
                            <img src="{{ asset("{$storagePath}{$value->file_path}") }}"
                                 alt="{{ $value->file_path }}"
                                 width="{{ $width ?? 100 }}px"
                                 height="{{ $height ?? 100 }}px"
                            >
                            @break
                        @default
                            <a href="{{ asset("{$storagePath}{$value->file_path}") }}">{{ $value->file_path }}</a>
                    @endswitch
                    <div>
                        <input class="form-check-input"
                               type="checkbox"
                               name="{{ $name }}_clear[]"
                               id="{{ $name }}{{ $key }}-clear"
                               value="{{ $value->file_path }}"
                        >
                        <label class="form-check-label" for="{{ $name }}{{ $key }}-clear">
                            Удалить
                        </label>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
    @for($i = 1; $i <= $max; ++$i)
        <div class="input-group">
            <input type="file"
                   class="form-control"
                   id="{{ $name }}{{ $i }}"
                   name="{{ $name }}[]"
                   accept="{{ $type }}/*"
            >
            <label class="input-group-text" for="{{ $name }}{{ $i }}">{{ $placeholder ?? '' }} {{ $i }}</label>
        </div>
    @endfor
</div>
