<tr>
    <td>{{ $title }}</td>
    <td>
        @if($values)
            @php
                $storagePath = (new \App\Services\BaseService())->getStoragePath();
            @endphp
            @foreach($values as $value)
                <img src="{{ asset("{$storagePath}{$value->file_path}") }}"
                     alt="{{ $alt ?? '' }}"
                     width="{{ $width ?? 100 }}px"
                     height="{{ $height ?? 100 }}px"
                >
            @endforeach
        @endif
    </td>
</tr>
