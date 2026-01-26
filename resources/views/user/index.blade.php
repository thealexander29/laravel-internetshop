@extends('layouts.main')

@section('title')
    Пользователи
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('users') }}
@endsection

@section('content')
    @include('entity.index', [
        'entityName'     => 'user',
        'entities'       => $users,
        'entity'         => auth()->user(),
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
