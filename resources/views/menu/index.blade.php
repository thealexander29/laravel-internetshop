@extends('layouts.main')

@section('title')
    Меню
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('menus') }}
@endsection

@section('content')
    @include('entity.index', [
        'entityName'     => 'menu',
        'entities'       => $menus,
        'withPagination' => true,
        'values'         => [
            ['title' => 'ID', 'field' => 'id', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Заголовок', 'field' => 'title', 'type' => 'show', 'route' => 'menu.show', 'with_sort' => true],
            ['title' => 'Ссылка', 'field' => 'url', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Тип меню', 'field' => 'type', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Активность', 'field' => 'activeTitle', 'type' => 'text', 'with_sort' => true, 'sort' => 'active'],
            ['title' => 'Сортировка', 'field' => 'sort', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Родительский элемент меню', 'field' => 'parent', 'type' => 'entity', 'route' => 'menu.show', 'with_sort' => true, 'sort' => 'parent_id'],
            ['title' => 'Дата создания', 'field' => 'created_at', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Дата изменения', 'field' => 'updated_at', 'type' => 'text', 'with_sort' => true],
        ],
    ])
@endsection
