@extends('layouts.main')

@section('title')
    Добавить пользователя
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('create_user') }}
@endsection

@section('content')
    <form action="{{ route('user.store') }}" method="post">
        @csrf
        <div class="mb-3">
            <input type="text"
                   name="name"
                   value="{{ old('name') }}"
                   class="form-control"
                   placeholder="Имя"
            >
        </div>
        <div class="mb-3">
            <input type="email"
                   name="email"
                   value="{{ old('email') }}"
                   class="form-control"
                   placeholder="Email"
            >
        </div>
        <div class="mb-3">
            <input type="password"
                   name="password"
                   value="{{ old('password') }}"
                   class="form-control"
                   placeholder="Пароль"
            >
        </div>
        <div class="mb-3">
            <input type="password"
                   name="password_confirmation"
                   value="{{ old('password_confirmation') }}"
                   class="form-control"
                   placeholder="Подтверждение пароля"
            >
        </div>
        <div class="mb-3">
            <input type="text"
                   name="surname"
                   value="{{ old('surname') }}"
                   class="form-control"
                   placeholder="Фамилия"
            >
        </div>
        <div class="mb-3">
            <input type="text"
                   name="patronymic"
                   value="{{ old('patronymic') }}"
                   class="form-control"
                   placeholder="Отчество"
            >
        </div>
        <div class="mb-3">
            <input type="text"
                   name="age"
                   value="{{ old('age') }}"
                   class="form-control"
                   placeholder="Возраст"
            >
        </div>
        <div class="mb-3">
            <input type="text"
                   name="address"
                   value="{{ old('address') }}"
                   class="form-control"
                   placeholder="Адрес"
            >
        </div>
        <div class="mb-3">
            <select name="gender"
                    class="custom-select form-control-border"
                    id="gender"
            >
                <option disabled selected>Пол</option>
                <option {{ (int)old('gender') === 1 ? 'selected' : '' }} value="1">Мужской</option>
                <option {{ (int)old('gender') === 2 ? 'selected' : '' }} value="2">Женский</option>
            </select>
        </div>
        <div class="mb-3">
            <input type="submit" class="btn btn-primary" value="Добавить">
        </div>
    </form>
@endsection
