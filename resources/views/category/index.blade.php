@extends('layouts.main')

@section('title')
    Категории
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('categories') }}
@endsection

@section('filter')
    @include('input.text', ['name' => 'id', 'placeholder' => 'ID', 'value' => $data['id'] ?? ''])
    @include('input.text', ['name' => 'title', 'placeholder' => 'Наименование', 'value' => $data['title'] ?? ''])
    @include('input.text', ['name' => 'code', 'placeholder' => 'Код', 'value' => $data['code'] ?? ''])
    @include('input.entity_multiple', ['name' => 'parents', 'entitiesName' => 'parents', 'placeholder' => 'Выберите родительские категории', 'values' => $parents, 'valuesIds' => $data['parents'] ?? []])
    @include('input.checkbox', ['name' => 'active', 'placeholder' => 'Активность', 'value' => $data['active'] ?? ''])
    @include('input.number_interval', ['name' => 'sorts', 'placeholder' => 'Сортировка', 'values' => $data['sorts'] ?? []])
    @include('input.date_interval', ['name' => 'created_at', 'placeholder' => 'Дата создания', 'values' => $data['created_at'] ?? []])
    @include('input.date_interval', ['name' => 'updated_at', 'placeholder' => 'Дата изменения', 'values' => $data['updated_at'] ?? []])
@endsection

@section('content')
    @include('entity.index', [
        'entityName'     => 'category',
        'entities'       => $categories,
        'withFilter'     => true,
        'withPagination' => true,
        'values'         => [
            ['title' => 'ID', 'field' => 'id', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Наименование', 'field' => 'title', 'type' => 'show', 'route' => 'category.show', 'with_sort' => true],
            ['title' => 'Код', 'field' => 'code', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Изображение', 'field' => 'preview_image', 'type' => 'image', 'alt' => 'preview_image'],
            ['title' => 'Фоновое изображение', 'field' => 'background_image', 'type' => 'image', 'alt' => 'background_image'],
            ['title' => 'Родительская категория', 'field' => 'parent', 'type' => 'entity', 'route' => 'category.show', 'with_sort' => true, 'sort' => 'parent_id'],
            ['title' => 'Активность', 'field' => 'activeTitle', 'type' => 'text', 'with_sort' => true, 'sort' => 'active'],
            ['title' => 'Сортировка', 'field' => 'sort', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Дата создания', 'field' => 'created_at', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Дата изменения', 'field' => 'updated_at', 'type' => 'text', 'with_sort' => true],
        ],
    ])
@endsection
