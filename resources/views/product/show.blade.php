@extends('layouts.main')

@section('title')
    {{ $product->title }}
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('product', $product) }}
@endsection

@section('show_table_body')
    @include('show.text', ['title' => 'ID', 'value' => $product->id])
    @include('show.text', ['title' => 'Наименование', 'value' => $product->title])
    @include('show.text', ['title' => 'Описание', 'value' => $product->description])
    @include('show.text', ['title' => 'Контент', 'value' => $product->content])
    @include('show.text', ['title' => 'SKU', 'value' => $product->sku])
    @include('show.text', ['title' => 'Цена', 'value' => $product->price])
    @include('show.text', ['title' => 'Старая цена', 'value' => $product->old_price])
    @include('show.text', ['title' => 'Количество на складе', 'value' => $product->count])
    @include('show.image', ['title' => 'Изображение', 'value' => $product->preview_image, 'alt' => 'preview_image'])
    @include('show.image_multiple', ['title' => 'Изображения', 'values' => $product->productImages, 'alt' => 'product_image'])
    @include('show.text', ['title' => 'Новинка', 'value' => $product->newTitle])
    @include('show.text', ['title' => 'Хит', 'value' => $product->hitTitle])
    @include('show.text', ['title' => 'Активность', 'value' => $product->activeTitle])
    @include('show.text', ['title' => 'Сортировка', 'value' => $product->sort])
    @include('show.entity', ['title' => 'Категория', 'value' => $product->category, 'route' => 'category.show'])
    @include('show.entity_multiple', ['title' => 'Теги', 'values' => $product->tags, 'route' => 'tag.show'])
    @include('show.entity_multiple', ['title' => 'Цвета', 'values' => $product->colors, 'route' => 'color.show'])
    @include('show.entity', ['title' => 'Группа', 'value' => $product->group, 'route' => 'group.show'])
    @include('show.text', ['title' => 'Дата создания', 'value' => $product->created_at])
    @include('show.text', ['title' => 'Дата изменения', 'value' => $product->updated_at])
    @include('show.link', ['title' => 'Баннеры', 'value' => $product->banners->count(), 'route' => 'banner.index', 'query' => ['products[]' => $product->id]])
    @include('show.link', ['title' => 'Отзывы', 'value' => $product->productReviews->count(), 'route' => 'product_review.index', 'query' => ['products[]' => $product->id]])
@endsection

@section('content')
    @include('entity.show', ['entityName' => 'product', 'entity' => $product])
@endsection
