@extends('layouts.main')

@section('title')
    Добавить пользователя
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('create_user') }}
@endsection

@section('form_data')
    @include('input.text', ['name' => 'name', 'placeholder' => 'Имя'])
    @include('input.email', ['name' => 'email', 'placeholder' => 'Email'])
    @include('input.password', ['name' => 'password', 'placeholder' => 'Новый пароль'])
    @include('input.password', ['name' => 'password_confirmation', 'placeholder' => 'Подтверждение пароля'])
    @include('input.text', ['name' => 'surname', 'placeholder' => 'Фамилия'])
    @include('input.text', ['name' => 'patronymic', 'placeholder' => 'Отчество'])
    @include('input.number', ['name' => 'age', 'placeholder' => 'Возраст', 'min' => 0])
    @include('input.text', ['name' => 'address', 'placeholder' => 'Адрес'])
    @include('input.select', ['name' => 'gender', 'placeholder' => 'Пол', 'values' => \App\Models\User::getGenders()])
    @can('canSetRole', auth()->user())
        @include('input.select', ['name' => 'role', 'placeholder' => 'Роль', 'values' => \App\Models\User::getRoles()])
    @endcan
    @can('canSetBalance', auth()->user())
        @include('input.number', ['name' => 'balance', 'placeholder' => 'Баланс', 'min' => 0])
    @endcan
@endsection

@section('content')
    @include('entity.create', ['entityName' => 'user'])
@endsection
