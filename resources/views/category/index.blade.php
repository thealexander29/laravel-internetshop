@extends('layouts.main')

@section('title')
    Категории
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('categories') }}
@endsection

@section('content')
    @include('entity.index', ['entityName' => 'category', 'entities' => $categories, 'values' => [
        ['title' => 'ID', 'field' => 'id', 'type' => 'text'],
        ['title' => 'Наименование', 'field' => 'title', 'type' => 'show', 'route' => 'category.show'],
        ['title' => 'Код', 'field' => 'code', 'type' => 'text'],
        ['title' => 'Изображение', 'field' => 'preview_image', 'type' => 'image', 'alt' => 'preview_image'],
        ['title' => 'Фоновое изображение', 'field' => 'background_image', 'type' => 'image', 'alt' => 'background_image'],
        ['title' => 'Родительская категория', 'field' => 'parent', 'type' => 'entity', 'route' => 'category.show'],
        ['title' => 'Активность', 'field' => 'activeTitle', 'type' => 'text'],
        ['title' => 'Сортировка', 'field' => 'sort', 'type' => 'text'],
    ]])
@endsection
