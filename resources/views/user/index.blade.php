@extends('layouts.main')

@section('title')
    Пользователи
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('users') }}
@endsection

@section('content')
    <div class="col-12">
        <div class="card">
            @can('create', auth()->user())
                <div class="card-header">
                    <a href="{{ route('user.create') }}" class="btn btn-primary">Добавить</a>
                </div>
            @endcan
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Имя</th>
                        <th>Фамилия</th>
                        <th>Отчество</th>
                        <th>Email</th>
                        <th>Возраст</th>
                        <th>Пол</th>
                        <th>Адрес</th>
                        <th>Роль</th>
                        <th>Баланс</th>
                    </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td><a href="{{ route('user.show', $user->id) }}">{{ $user->name }}</a></td>
                                <td>{{ $user->surname }}</td>
                                <td>{{ $user->patronymic }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->age }}</td>
                                <td>{{ $user->genderTitle }}</td>
                                <td>{{ $user->address }}</td>
                                <td>{{ $user->role }}</td>
                                <td>{{ $user->balance }}</td>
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
