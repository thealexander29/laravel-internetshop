<div class="col-12">
    <div class="card">
        <div class="card-header">
            <a href="{{ route("{$entity}.create") }}" class="btn btn-primary">Добавить</a>
        </div>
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
                                $field = $value['field'];
                                $fieldKey = empty($value['is_multiple']) ? 'value' : 'values';
                                $fieldValue = $value['type'] === 'show' ? $entityItem : $entityItem->$field;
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
