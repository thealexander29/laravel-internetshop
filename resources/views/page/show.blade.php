<div class="col-12">
    <div class="card">
        <div class="card-header d-flex p-3">
            <div class="me-3">
                <a href="{{ route("{$entity}.edit", $$entity->id) }}" class="btn btn-primary">Редактировать</a>
            </div>
            <div>
                <form action="{{ route("{$entity}.delete", $$entity->id) }}" method="post">
                    @csrf
                    @method('delete')
                    <input type="submit" class="btn btn-danger" value="Удалить">
                </form>
            </div>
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
