@extends('layouts.main')

@section('title')
    Баннеры
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('banners') }}
@endsection

@section('filter')
    @include('input.text', ['name' => 'id', 'placeholder' => 'ID', 'value' => $data['id'] ?? ''])
    @include('input.text', ['name' => 'title', 'placeholder' => 'Заголовок', 'value' => $data['title'] ?? ''])
    @include('input.entity_multiple', ['name' => 'products', 'entitiesName' => 'products', 'placeholder' => 'Выберите продукты', 'values' => $products, 'valuesIds' => $data['products'] ?? []])
    @include('input.entity_multiple', ['name' => 'categories', 'entitiesName' => 'categories', 'placeholder' => 'Выберите категории', 'values' => $categories, 'valuesIds' => $data['categories'] ?? []])
    @include('input.select_multiple', ['name' => 'types', 'placeholder' => 'Выберите типы баннеров', 'values' => \App\Models\Banner::getTypes(), 'valuesKeys' => $data['types'] ?? []])
    @include('input.checkbox', ['name' => 'active', 'placeholder' => 'Активность', 'value' => $data['active'] ?? ''])
    @include('input.number_interval', ['name' => 'sorts', 'placeholder' => 'Сортировка', 'values' => $data['sorts'] ?? []])
    @include('input.date_interval', ['name' => 'created_at', 'placeholder' => 'Дата создания', 'values' => $data['created_at'] ?? []])
    @include('input.date_interval', ['name' => 'updated_at', 'placeholder' => 'Дата изменения', 'values' => $data['updated_at'] ?? []])
@endsection

@section('content')
    @include('entity.index', [
        'entityName'     => 'banner',
        'entities'       => $banners,
        'withFilter'     => true,
        'withPagination' => true,
        'values'         => [
            ['title' => 'ID', 'field' => 'id', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Заголовок', 'field' => 'title', 'type' => 'show', 'route' => 'banner.show', 'with_sort' => true],
            ['title' => 'Изображение', 'field' => 'image', 'type' => 'image', 'alt' => 'image', 'height' => 60],
            ['title' => 'Продукт', 'field' => 'product', 'type' => 'entity', 'route' => 'product.show', 'with_sort' => true, 'sort' => 'product_id'],
            ['title' => 'Категория', 'field' => 'category', 'type' => 'entity', 'route' => 'category.show', 'with_sort' => true, 'sort' => 'category_id'],
            ['title' => 'Тип баннера', 'field' => 'type', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Активность', 'field' => 'activeTitle', 'type' => 'text', 'with_sort' => true, 'sort' => 'active'],
            ['title' => 'Сортировка', 'field' => 'sort', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Дата создания', 'field' => 'created_at', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Дата изменения', 'field' => 'updated_at', 'type' => 'text', 'with_sort' => true],
        ],
    ])
@endsection
