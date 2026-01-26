@extends('layouts.main')

@section('title')
    Отзывы на продукты
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('product_reviews') }}
@endsection

@section('content')
    @include('entity.index', [
        'entityName'     => 'product_review',
        'entities'       => $productReviews,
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
