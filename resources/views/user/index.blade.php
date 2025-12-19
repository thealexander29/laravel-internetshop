@extends('layouts.main')

@section('title')
    Пользователи
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('users') }}
@endsection

@section('content')
    @include('entity.index', [
    'entityName' => 'user',
    'entities'   => $users,
    'withPolicy' => true,
    'entity'     => auth()->user(),
    'values'     => [
        ['title' => 'ID', 'field' => 'id', 'type' => 'text'],
        ['title' => 'Имя', 'field' => 'name', 'type' => 'show', 'route' => 'user.show'],
        ['title' => 'Фамилия', 'field' => 'surname', 'type' => 'text'],
        ['title' => 'Отчество', 'field' => 'patronymic', 'type' => 'text'],
        ['title' => 'Email', 'field' => 'email', 'type' => 'text'],
        ['title' => 'Возраст', 'field' => 'age', 'type' => 'text'],
        ['title' => 'Пол', 'field' => 'genderTitle', 'type' => 'text'],
        ['title' => 'Адрес', 'field' => 'address', 'type' => 'text'],
        ['title' => 'Роль', 'field' => 'role', 'type' => 'text'],
        ['title' => 'Баланс', 'field' => 'balance', 'type' => 'text'],
    ]])
@endsection
