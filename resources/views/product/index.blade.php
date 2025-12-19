@extends('layouts.main')

@section('title')
    Продукты
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('products') }}
@endsection

@section('content')
    @include('entity.index', ['entityName' => 'product', 'entities' => $products, 'values' => [
        ['title' => 'ID', 'field' => 'id', 'type' => 'text'],
        ['title' => 'Наименование', 'field' => 'title', 'type' => 'show', 'route' => 'product.show'],
        ['title' => 'SKU', 'field' => 'sku', 'type' => 'text'],
        ['title' => 'Изображение', 'field' => 'preview_image', 'type' => 'image', 'alt' => 'preview_image'],
        ['title' => 'Цена', 'field' => 'price', 'type' => 'text'],
        ['title' => 'Цена без скидки', 'field' => 'old_price', 'type' => 'text'],
        ['title' => 'Количество на складе', 'field' => 'count', 'type' => 'text'],
        ['title' => 'Категория', 'field' => 'category', 'type' => 'entity', 'route' => 'category.show'],
        ['title' => 'Активность', 'field' => 'activeTitle', 'type' => 'text'],
        ['title' => 'Сортировка', 'field' => 'sort', 'type' => 'text'],
    ]])
@endsection
