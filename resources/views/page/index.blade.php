@extends('layouts.main')

@section('title')
    Страницы сайта
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('pages') }}
@endsection

@section('content')
    @include('entity.index', ['entityName' => 'page', 'entities' => $pages, 'values' => [
        ['title' => 'ID', 'field' => 'id', 'type' => 'text'],
        ['title' => 'Наименование', 'field' => 'title', 'type' => 'show', 'route' => 'page.show'],
        ['title' => 'Код', 'field' => 'code', 'type' => 'text'],
        ['title' => 'Фоновое изображение', 'field' => 'background_image', 'type' => 'image', 'alt' => 'background_image', 'height' => 60],
        ['title' => 'Родительская страница', 'field' => 'parent', 'type' => 'entity', 'route' => 'page.show'],
    ]])
@endsection
