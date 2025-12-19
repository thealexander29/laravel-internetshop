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
@endsection

@section('content')
    @include('entity.show', ['entityName' => 'category', 'entity' => $category])
@endsection
