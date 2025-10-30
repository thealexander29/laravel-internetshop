<div class="mb-3">
    @if(empty($values) === false && $values->count() > 0)
        <div class="form-check">
            <input class="form-check-input"
                   type="checkbox"
                   name="{{ $name }}_clear"
                   id="{{ $name }}-clear"
                   value="1"
            >
            <label class="form-check-label" for="{{ $name }}-clear">
                Удалить старые файлы
            </label>
        </div>
        <div>
            @foreach($values as $value)
                <img src="{{ asset("storage/{$value->file_path}") }}"
                     alt="{{ $value->file_path }}"
                     width="100px"
                >
            @endforeach
        </div>
    @endif
    @for($i = 1; $i <= $max; ++$i)
        <div class="input-group">
            <input type="file"
                   class="form-control"
                   id="{{ $name }}{{ $i }}"
                   name="{{ $name }}[]"
            >
            <label class="input-group-text" for="{{ $name }}{{ $i }}">{{ $placeholder ?? '' }} {{ $i }}</label>
        </div>
    @endfor
</div>
