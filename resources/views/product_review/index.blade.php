@extends('layouts.main')

@section('title')
    Отзывы на продукты
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('product_reviews') }}
@endsection

@section('content')
    @include('entity.index', ['entityName' => 'product_review', 'entities' => $productReviews, 'values' => [
        ['title' => 'ID', 'field' => 'id', 'type' => 'text'],
        ['title' => 'Заголовок', 'field' => 'title', 'type' => 'show', 'route' => 'product_review.show'],
        ['title' => 'Продукт', 'field' => 'product', 'type' => 'entity', 'route' => 'product.show'],
        ['title' => 'Имя автора', 'field' => 'user_name', 'type' => 'text'],
        ['title' => 'Рейтинг', 'field' => 'rating', 'type' => 'text'],
        ['title' => 'Активность', 'field' => 'activeTitle', 'type' => 'text'],
    ]])
@endsection
