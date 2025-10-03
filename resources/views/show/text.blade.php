<tr {{ empty($classTr) === false ? "class={$classTr}" : '' }}>
    <td {{ empty($classTd) === false ? "class={$classTd}" : '' }}>
        @if(empty($strong) === false)
            <strong>{{ $title }}</strong>
        @else
            {{ $title }}
        @endif
    </td>
    <td {{ empty($classTd) === false ? "class={$classTd}" : '' }}>
        @if(empty($strong) === false)
            <strong>{{ $value }}</strong>
        @else
            {{ $value }}
        @endif
    </td>
</tr>
