<tr>
    <td>{{ $title }}</td>
    <td>
        @if($value)
            @php
                $storagePath = (new \App\Services\BaseService())->getStoragePath();
            @endphp
            <img src="{{ asset("{$storagePath}{$value}") }}"
                 alt="{{ $alt ?? '' }}"
                 width="{{ $width ?? 100 }}px"
                 height="{{ $height ?? 100 }}px"
            >
        @endif
    </td>
</tr>
