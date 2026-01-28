@extends('layouts.main')

@section('title')
    Продукты
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('products') }}
@endsection

@section('filter')
    @include('input.text', ['name' => 'id', 'placeholder' => 'ID', 'value' => $data['id'] ?? ''])
    @include('input.text', ['name' => 'keyword', 'placeholder' => 'Поиск', 'value' => $data['keyword'] ?? ''])
    @include('input.number_interval', ['name' => 'prices', 'placeholder' => 'Цена', 'values' => $data['prices'] ?? []])
    @include('input.number_interval', ['name' => 'counts', 'placeholder' => 'Количество на складе', 'values' => $data['counts'] ?? []])
    @include('input.checkbox', ['name' => 'new', 'placeholder' => 'Новинка', 'value' => $data['new'] ?? ''])
    @include('input.checkbox', ['name' => 'hit', 'placeholder' => 'Хит', 'value' => $data['hit'] ?? ''])
    @include('input.checkbox', ['name' => 'active', 'placeholder' => 'Активность', 'value' => $data['active'] ?? ''])
    @include('input.entity_multiple', ['name' => 'categories', 'entitiesName' => 'categories', 'placeholder' => 'Выберите категории', 'values' => $categories, 'valuesIds' => $data['categories'] ?? []])
    @include('input.entity_multiple', ['name' => 'tags', 'entitiesName' => 'tags', 'placeholder' => 'Выберите теги', 'values' => $tags, 'valuesIds' => $data['tags'] ?? []])
    @include('input.entity_multiple', ['name' => 'colors', 'entitiesName' => 'colors', 'placeholder' => 'Выберите цвета', 'values' => $colors, 'valuesIds' => $data['colors'] ?? []])
    @include('input.entity_multiple', ['name' => 'groups', 'entitiesName' => 'groups', 'placeholder' => 'Выберите группы', 'values' => $groups, 'valuesIds' => $data['groups'] ?? []])
    @include('input.number_interval', ['name' => 'sorts', 'placeholder' => 'Сортировка', 'values' => $data['sorts'] ?? []])
    @include('input.date_interval', ['name' => 'created_at', 'placeholder' => 'Дата создания', 'values' => $data['created_at'] ?? []])
    @include('input.date_interval', ['name' => 'updated_at', 'placeholder' => 'Дата изменения', 'values' => $data['updated_at'] ?? []])
@endsection

@section('content')
    @include('entity.index', [
        'data'           => $data,
        'entityName'     => 'product',
        'entities'       => $products,
        'withFilter'     => true,
        'withPagination' => true,
        'values'         => [
            ['title' => 'ID', 'field' => 'id', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Наименование', 'field' => 'title', 'type' => 'show', 'route' => 'product.show', 'with_sort' => true],
            ['title' => 'SKU', 'field' => 'sku', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Изображение', 'field' => 'preview_image', 'type' => 'image', 'alt' => 'preview_image'],
            ['title' => 'Цена', 'field' => 'price', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Цена без скидки', 'field' => 'old_price', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Количество на складе', 'field' => 'count', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Категория', 'field' => 'category', 'type' => 'entity', 'route' => 'category.show', 'with_sort' => true, 'sort' => 'category_id'],
            ['title' => 'Активность', 'field' => 'activeTitle', 'type' => 'text', 'with_sort' => true, 'sort' => 'active'],
            ['title' => 'Сортировка', 'field' => 'sort', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Дата создания', 'field' => 'created_at', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Дата изменения', 'field' => 'updated_at', 'type' => 'text', 'with_sort' => true],
        ],
    ])
@endsection
