@extends('layouts.main')

@section('title')
    {{ $category->title }}
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('category', $category) }}
@endsection

@section('show_table_body')
    @include('show.text', ['title' => 'ID', 'value' => $category->id])
    @include('show.text', ['title' => 'Наименование', 'value' => $category->title])
    @include('show.text', ['title' => 'Код', 'value' => $category->code])
    @include('show.image', ['title' => 'Изображение', 'value' => $category->preview_image, 'alt' => 'preview_image'])
    @include('show.image', ['title' => 'Фоновое изображение', 'value' => $category->background_image, 'alt' => 'background_image'])
    @include('show.text', ['title' => 'Активность', 'value' => $category->activeTitle])
    @include('show.text', ['title' => 'Сортировка', 'value' => $category->sort])
    @include('show.entity', ['title' => 'Родительская категория', 'value' => $category->parent, 'route' => 'category.show'])
    @include('show.text', ['title' => 'Дата создания', 'value' => $category->created_at])
    @include('show.text', ['title' => 'Дата изменения', 'value' => $category->updated_at])
    @include('show.link', ['title' => 'Продукты', 'value' => $category->products->count(), 'route' => 'product.index', 'query' => ['categories[]' => $category->id]])
    @include('show.link', ['title' => 'Баннеры', 'value' => $category->banners->count(), 'route' => 'banner.index', 'query' => ['categories[]' => $category->id]])
    @include('show.link', ['title' => 'Дочерние категории', 'value' => $category->children->count(), 'route' => 'category.index', 'query' => ['parents[]' => $category->id]])
@endsection

@section('content')
    @include('entity.show', ['entityName' => 'category', 'entity' => $category])
@endsection
