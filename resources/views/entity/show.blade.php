@php
    if (isset($buttons) === false) {
        $buttons = [
            ['name' => 'edit', 'policy' => 'update', 'entityName' => $entityName ?? '', 'entity' => $entity ?? null],
            ['name' => 'delete', 'policy' => 'update', 'entityName' => $entityName ?? '', 'entity' => $entity ?? null],
        ];
    }
@endphp
<div class="col-12">
    <div class="card">
        <div class="card-header d-flex p-3">
            @foreach($buttons as $button)
                @if(isset($button['condition']) === false || $button['condition'])
                    @if(empty($withPolicy) === false && empty($button['policy']) === false)
                        @can($button['policy'], $entity)
                            @include("button.{$button['name']}", $button)
                        @endcan
                    @else
                        @include("button.{$button['name']}", $button)
                    @endif
                @endif
            @endforeach
        </div>
        <!-- /.card-header -->
        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
                <tbody>
                    @yield('show_table_body')
                </tbody>
            </table>
        </div>
        <!-- /.card-body -->
    </div>
    <!-- /.card -->
</div>
