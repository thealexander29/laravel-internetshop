@extends('layouts.main')

@section('title')
    Меню
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('menus') }}
@endsection

@section('filter')
    @include('input.text', ['name' => 'id', 'placeholder' => 'ID', 'value' => $data['id'] ?? ''])
    @include('input.text', ['name' => 'title', 'placeholder' => 'Заголовок', 'value' => $data['title'] ?? ''])
    @include('input.text', ['name' => 'url', 'placeholder' => 'Ссылка', 'value' => $data['url'] ?? ''])
    @include('input.select_multiple', ['name' => 'types', 'placeholder' => 'Выберите типы меню', 'values' => \App\Models\Menu::getTypes(), 'valuesKeys' => $data['types'] ?? []])
    @include('input.entity_multiple', ['name' => 'parents', 'entitiesName' => 'parents', 'placeholder' => 'Выберите родительские элементы меню', 'values' => $parents, 'valuesIds' => $data['parents'] ?? []])
    @include('input.checkbox', ['name' => 'active', 'placeholder' => 'Активность', 'value' => $data['active'] ?? ''])
    @include('input.number_interval', ['name' => 'sorts', 'placeholder' => 'Сортировка', 'values' => $data['sorts'] ?? []])
    @include('input.date_interval', ['name' => 'created_at', 'placeholder' => 'Дата создания', 'values' => $data['created_at'] ?? []])
    @include('input.date_interval', ['name' => 'updated_at', 'placeholder' => 'Дата изменения', 'values' => $data['updated_at'] ?? []])
@endsection

@section('content')
    @include('entity.index', [
        'entityName'     => 'menu',
        'entities'       => $menus,
        'withFilter'     => true,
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
