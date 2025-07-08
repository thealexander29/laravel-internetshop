@extends('layouts.main')

@section('title')
    Группы
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('groups') }}
@endsection

@section('content')
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <a href="{{ route('group.create') }}" class="btn btn-primary">Добавить</a>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Наименование</th>
                    </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $group)
                            <tr>
                                <td>{{ $group->id }}</td>
                                <td><a href="{{ route('group.show', $group->id) }}">{{ $group->title }}</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
@endsection
