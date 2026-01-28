@extends('layouts.main')

@section('title')
    Пользователи
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('users') }}
@endsection

@section('filter')
    @include('input.text', ['name' => 'id', 'placeholder' => 'ID', 'value' => $data['id'] ?? ''])
    @include('input.text', ['name' => 'name', 'placeholder' => 'Имя', 'value' => $data['name'] ?? ''])
    @include('input.text', ['name' => 'surname', 'placeholder' => 'Фамилия', 'value' => $data['surname'] ?? ''])
    @include('input.text', ['name' => 'patronymic', 'placeholder' => 'Отчество', 'value' => $data['patronymic'] ?? ''])
    @include('input.text', ['name' => 'email', 'placeholder' => 'Email', 'value' => $data['email'] ?? ''])
    @include('input.number_interval', ['name' => 'ages', 'placeholder' => 'Возраст', 'values' => $data['ages'] ?? []])
    @include('input.select_multiple', ['name' => 'genders', 'placeholder' => 'Выберите полы', 'values' => \App\Models\User::getGenders(), 'valuesKeys' => $data['genders'] ?? []])
    @include('input.text', ['name' => 'address', 'placeholder' => 'Адрес', 'value' => $data['address'] ?? ''])
    @include('input.select_multiple', ['name' => 'roles', 'placeholder' => 'Выберите роли', 'values' => \App\Models\User::getRoles(), 'valuesKeys' => $data['roles'] ?? []])
    @include('input.number_interval', ['name' => 'balances', 'placeholder' => 'Баланс', 'values' => $data['balances'] ?? []])
    @include('input.date_interval', ['name' => 'created_at', 'placeholder' => 'Дата регистрации', 'values' => $data['created_at'] ?? []])
    @include('input.date_interval', ['name' => 'updated_at', 'placeholder' => 'Дата изменения', 'values' => $data['updated_at'] ?? []])
@endsection

@section('content')
    @include('entity.index', [
        'entityName'     => 'user',
        'entities'       => $users,
        'entity'         => auth()->user(),
        'withFilter'     => true,
        'withPagination' => true,
        'withPolicy'     => true,
        'values'         => [
            ['title' => 'ID', 'field' => 'id', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Имя', 'field' => 'name', 'type' => 'show', 'route' => 'user.show', 'with_sort' => true],
            ['title' => 'Фамилия', 'field' => 'surname', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Отчество', 'field' => 'patronymic', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Email', 'field' => 'email', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Возраст', 'field' => 'age', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Пол', 'field' => 'genderTitle', 'type' => 'text', 'with_sort' => true, 'sort' => 'gender'],
            ['title' => 'Адрес', 'field' => 'address', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Роль', 'field' => 'role', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Баланс', 'field' => 'balance', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Дата регистрации', 'field' => 'created_at', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Дата изменения', 'field' => 'updated_at', 'type' => 'text', 'with_sort' => true],
        ],
    ])
@endsection
