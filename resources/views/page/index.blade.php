<div class="col-12">
    <div class="card">
        @if(empty($withPolicy) === false)
            @can('create', auth()->user())
                @include('button.create', ['entity' => $entity])
            @endcan
        @else
            @include('button.create', ['entity' => $entity])
        @endif
        <!-- /.card-header -->
        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
                <thead>
                <tr>
                    @foreach($values as $value)
                        <th>{{ $value['title'] }}</th>
                    @endforeach
                </tr>
                </thead>
                <tbody>
                @foreach($$entities as $entityItem)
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
        </div>
        <!-- /.card-body -->
    </div>
    <!-- /.card -->
</div>
