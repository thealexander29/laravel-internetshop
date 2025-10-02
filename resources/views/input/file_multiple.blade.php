<div class="mb-3">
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
