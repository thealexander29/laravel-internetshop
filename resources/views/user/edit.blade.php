@extends('layouts.main')

@section('title')
    Редактировать пользователя
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('edit_user', $user) }}
@endsection

@section('form_data')
    @include('input.hidden', ['name' => 'user_id', 'value' => $user->id])
    @include('input.text', ['name' => 'name', 'placeholder' => 'Имя', 'entity' => $user])
    @include('input.email', ['name' => 'email', 'placeholder' => 'Email', 'entity' => $user])
    @include('input.password', ['name' => 'password', 'placeholder' => 'Новый пароль'])
    @include('input.password', ['name' => 'password_confirmation', 'placeholder' => 'Подтверждение пароля'])
    @include('input.text', ['name' => 'surname', 'placeholder' => 'Фамилия', 'entity' => $user])
    @include('input.text', ['name' => 'patronymic', 'placeholder' => 'Отчество', 'entity' => $user])
    @include('input.number', ['name' => 'age', 'placeholder' => 'Возраст', 'min' => 0, 'entity' => $user])
    @include('input.text', ['name' => 'address', 'placeholder' => 'Адрес', 'entity' => $user])
    @include('input.select', ['name' => 'gender', 'placeholder' => 'Пол', 'values' => \App\Models\User::getGenders(), 'entity' => $user])
    @can('canSetRole', auth()->user())
        @include('input.select', ['name' => 'role', 'placeholder' => 'Роль', 'values' => \App\Models\User::getRoles(), 'entity' => $user])
    @endcan
    @can('canSetBalance', auth()->user())
        @include('input.number', ['name' => 'balance', 'placeholder' => 'Баланс', 'min' => 0, 'entity' => $user])
    @endcan
@endsection

@section('content')
    @include('entity.edit', ['entityName' => 'user', 'entity' => $user])
@endsection
