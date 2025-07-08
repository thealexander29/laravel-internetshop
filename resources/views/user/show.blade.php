@extends('layouts.main')

@section('title')
    Пользователь #{{ $user->id }}
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('user', $user) }}
@endsection

@section('content')
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex p-3">
                <div class="me-3">
                    <a href="{{ route('user.edit', $user->id) }}" class="btn btn-primary">Редактировать</a>
                </div>
                <div>
                    <form action="{{ route('user.delete', $user->id) }}" method="post">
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
                            <td>{{ $user->id }}</td>
                        </tr>
                        <tr>
                            <td>Имя</td>
                            <td>{{ $user->name }}</td>
                        </tr>
                        <tr>
                            <td>Фамилия</td>
                            <td>{{ $user->surname }}</td>
                        </tr>
                        <tr>
                            <td>Отчество</td>
                            <td>{{ $user->patronymic }}</td>
                        </tr>
                        <tr>
                            <td>Email</td>
                            <td>{{ $user->email }}</td>
                        </tr>
                        <tr>
                            <td>Возраст</td>
                            <td>{{ $user->age }}</td>
                        </tr>
                        <tr>
                            <td>Пол</td>
                            <td>{{ $user->genderTitle }}</td>
                        </tr>
                        <tr>
                            <td>Адрес</td>
                            <td>{{ $user->address }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
@endsection
