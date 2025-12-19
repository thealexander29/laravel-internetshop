@extends('layouts.main')

@section('title')
    Баннеры
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('banners') }}
@endsection

@section('content')
    @include('entity.index', ['entityName' => 'banner', 'entities' => $banners, 'values' => [
        ['title' => 'ID', 'field' => 'id', 'type' => 'text'],
        ['title' => 'Заголовок', 'field' => 'title', 'type' => 'show', 'route' => 'banner.show'],
        ['title' => 'Изображение', 'field' => 'image', 'type' => 'image', 'alt' => 'image', 'height' => 60],
        ['title' => 'Продукт', 'field' => 'product', 'type' => 'entity', 'route' => 'product.show'],
        ['title' => 'Категория', 'field' => 'category', 'type' => 'entity', 'route' => 'category.show'],
        ['title' => 'Тип баннера', 'field' => 'type', 'type' => 'text'],
        ['title' => 'Активность', 'field' => 'activeTitle', 'type' => 'text'],
        ['title' => 'Сортировка', 'field' => 'sort', 'type' => 'text'],
    ]])
@endsection
