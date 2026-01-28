@extends('layouts.main')

@section('title')
    Страницы сайта
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('pages') }}
@endsection

@section('filter')
    @include('input.text', ['name' => 'id', 'placeholder' => 'ID', 'value' => $data['id'] ?? ''])
    @include('input.text', ['name' => 'title', 'placeholder' => 'Заголовок', 'value' => $data['title'] ?? ''])
    @include('input.text', ['name' => 'code', 'placeholder' => 'Код', 'value' => $data['code'] ?? ''])
    @include('input.entity_multiple', ['name' => 'parents', 'entitiesName' => 'parents', 'placeholder' => 'Выберите родительские страницы', 'values' => $parents, 'valuesIds' => $data['parents'] ?? []])
    @include('input.date_interval', ['name' => 'created_at', 'placeholder' => 'Дата создания', 'values' => $data['created_at'] ?? []])
    @include('input.date_interval', ['name' => 'updated_at', 'placeholder' => 'Дата изменения', 'values' => $data['updated_at'] ?? []])
@endsection

@section('content')
    @include('entity.index', [
        'entityName'     => 'page',
        'entities'       => $pages,
        'withFilter'     => true,
        'withPagination' => true,
        'values'         => [
            ['title' => 'ID', 'field' => 'id', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Наименование', 'field' => 'title', 'type' => 'show', 'route' => 'page.show', 'with_sort' => true],
            ['title' => 'Код', 'field' => 'code', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Фоновое изображение', 'field' => 'background_image', 'type' => 'image', 'alt' => 'background_image', 'height' => 60],
            ['title' => 'Родительская страница', 'field' => 'parent', 'type' => 'entity', 'route' => 'page.show', 'with_sort' => true, 'sort' => 'parent_id'],
            ['title' => 'Дата создания', 'field' => 'created_at', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Дата изменения', 'field' => 'updated_at', 'type' => 'text', 'with_sort' => true],
        ],
    ])
@endsection
