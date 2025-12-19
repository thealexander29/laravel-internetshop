@extends('layouts.main')

@section('title')
    Меню
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('menus') }}
@endsection

@section('content')
    @include('entity.index', ['entityName' => 'menu', 'entities' => $menus, 'values' => [
        ['title' => 'ID', 'field' => 'id', 'type' => 'text'],
        ['title' => 'Заголовок', 'field' => 'title', 'type' => 'show', 'route' => 'menu.show'],
        ['title' => 'Ссылка', 'field' => 'url', 'type' => 'text'],
        ['title' => 'Тип меню', 'field' => 'type', 'type' => 'text'],
        ['title' => 'Активность', 'field' => 'activeTitle', 'type' => 'text'],
        ['title' => 'Сортировка', 'field' => 'sort', 'type' => 'text'],
        ['title' => 'Родительский элемент меню', 'field' => 'parent', 'type' => 'entity', 'route' => 'menu.show'],
    ]])
@endsection
