@extends('layouts.main')

@section('title')
    Баннеры
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('banners') }}
@endsection

@section('content')
    @include('entity.index', [
        'entityName'     => 'banner',
        'entities'       => $banners,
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
