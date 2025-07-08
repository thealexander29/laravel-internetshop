@extends('layouts.main')

@section('title')
    {{ $color->title }}
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('color', $color) }}
@endsection

@section('content')
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex p-3">
                <div class="me-3">
                    <a href="{{ route('color.edit', $color->id) }}" class="btn btn-primary">Редактировать</a>
                </div>
                <div>
                    <form action="{{ route('color.delete', $color->id) }}" method="post">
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
                        <tr>
                            <td>ID</td>
                            <td>{{ $color->id }}</td>
                        </tr>
                        <tr>
                            <td>Наименование</td>
                            <td>{{ $color->title }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
@endsection
