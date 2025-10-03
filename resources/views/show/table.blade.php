@php
    $showTable = false;
    if (isset($entities)) {
        foreach($entities as $entityItem) {
            if (empty($entityItem) === false) {
                $showTable = true;
            }
        }
    }
@endphp
<tr>
    <td>{{ $title }}</td>
    <td>
        @if ($showTable)
            <table class="table">
                <thead>
                <tr>
                    @foreach($values as $value)
                        <th scope="col">{{ $value['title'] }}</th>
                    @endforeach
                </tr>
                </thead>
                <tbody>
                @foreach($entities as $entityItem)
                    <tr>
                        @foreach($values as $value)
                            @php
                                $fieldKey = empty($value['is_multiple']) ? 'value' : 'values';
                                if (isset($value['value'])) {
                                    $fieldValue = $value['value'];
                                } elseif ($value['type'] === 'show') {
                                    $fieldValue = $entityItem;
                                } else {
                                    $field = $value['field'];
                                    $fieldValue = $entityItem->$field;
                                }
                            @endphp
                            <td>
                                @include("index.{$value['type']}", array_merge($value, [
                                    $fieldKey => $fieldValue,
                                ]))
                            </td>
                        @endforeach
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </td>
</tr>
