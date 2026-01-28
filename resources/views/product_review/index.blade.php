@extends('layouts.main')

@section('title')
    Отзывы на продукты
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('product_reviews') }}
@endsection

@section('filter')
    @include('input.text', ['name' => 'id', 'placeholder' => 'ID', 'value' => $data['id'] ?? ''])
    @include('input.text', ['name' => 'title', 'placeholder' => 'Заголовок', 'value' => $data['title'] ?? ''])
    @include('input.entity_multiple', ['name' => 'products', 'entitiesName' => 'products', 'placeholder' => 'Выберите продукты', 'values' => $products, 'valuesIds' => $data['products'] ?? []])
    @include('input.number_interval', ['name' => 'ratings', 'placeholder' => 'Рейтинг', 'min' => 1, 'max' => 5, 'values' => $data['ratings'] ?? []])
    @include('input.checkbox', ['name' => 'active', 'placeholder' => 'Активность', 'value' => $data['active'] ?? ''])
    @include('input.date_interval', ['name' => 'created_at', 'placeholder' => 'Дата создания', 'values' => $data['created_at'] ?? []])
    @include('input.date_interval', ['name' => 'updated_at', 'placeholder' => 'Дата изменения', 'values' => $data['updated_at'] ?? []])
@endsection

@section('content')
    @include('entity.index', [
        'entityName'     => 'product_review',
        'entities'       => $productReviews,
        'withFilter'     => true,
        'withPagination' => true,
        'values'         => [
            ['title' => 'ID', 'field' => 'id', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Заголовок', 'field' => 'title', 'type' => 'show', 'route' => 'product_review.show', 'with_sort' => true],
            ['title' => 'Продукт', 'field' => 'product', 'type' => 'entity', 'route' => 'product.show', 'with_sort' => true, 'sort' => 'product_id'],
            ['title' => 'Имя автора', 'field' => 'user_name', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Рейтинг', 'field' => 'rating', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Активность', 'field' => 'activeTitle', 'type' => 'text', 'with_sort' => true, 'sort' => 'active'],
            ['title' => 'Дата создания', 'field' => 'created_at', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Дата изменения', 'field' => 'updated_at', 'type' => 'text', 'with_sort' => true],
        ],
    ])
@endsection
