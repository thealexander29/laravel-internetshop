@extends('layouts.main')

@section('title')
    {{ $banner->title }}
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('banner', $banner) }}
@endsection

@section('show_table_body')
    @include('show.text', ['title' => 'ID', 'value' => $banner->id])
    @include('show.text', ['title' => 'Заголовок', 'value' => $banner->title])
    @include('show.image', ['title' => 'Изображение', 'value' => $banner->image, 'alt' => 'image', 'height' => 60])
    @include('show.text', ['title' => 'Контент', 'value' => $banner->content])
    @include('show.text', ['title' => 'Текст кнопки', 'value' => $banner->button_text])
    @include('show.text', ['title' => 'Ссылка на кнопке', 'value' => $banner->button_url])
    @include('show.entity', ['title' => 'Продукт', 'value' => $banner->product, 'route' => 'product.show'])
    @include('show.entity', ['title' => 'Категория', 'value' => $banner->category, 'route' => 'category.show'])
    @include('show.text', ['title' => 'Тип баннера', 'value' => $banner->type])
    @include('show.text', ['title' => 'Активность', 'value' => $banner->activeTitle])
    @include('show.text', ['title' => 'Сортировка', 'value' => $banner->sort])
    @include('show.text', ['title' => 'Дата создания', 'value' => $banner->created_at])
    @include('show.text', ['title' => 'Дата изменения', 'value' => $banner->updated_at])
@endsection

@section('content')
    @include('entity.show', ['entityName' => 'banner', 'entity' => $banner])
@endsection
