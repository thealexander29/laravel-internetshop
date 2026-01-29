@extends('layouts.main')

@section('title')
    {{ $page->title }}
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('page', $page) }}
@endsection

@section('show_table_body')
    @include('show.text', ['title' => 'ID', 'value' => $page->id])
    @include('show.text', ['title' => 'Наименование', 'value' => $page->title])
    @include('show.text', ['title' => 'Код', 'value' => $page->code])
    @include('show.image', ['title' => 'Фоновое изображение', 'value' => $page->background_image, 'alt' => 'background_image', 'height' => 60])
    @include('show.entity', ['title' => 'Родительская страница', 'value' => $page->parent, 'route' => 'page.show'])
    @include('show.text', ['title' => 'Контент', 'value' => $page->content])
    @include('show.text', ['title' => 'Дата создания', 'value' => $page->created_at])
    @include('show.text', ['title' => 'Дата изменения', 'value' => $page->updated_at])
    @include('show.link', ['title' => 'Дочерние страницы', 'value' => $page->children->count(), 'route' => 'page.index', 'query' => ['parents[]' => $page->id]])
@endsection

@section('content')
    @include('entity.show', ['entityName' => 'page', 'entity' => $page])
@endsection
