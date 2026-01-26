@extends('layouts.main')

@section('title')
    Продукты
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('products') }}
@endsection

@section('content')
    @include('entity.index', [
        'data'           => $data,
        'entityName'     => 'product',
        'entities'       => $products,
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
