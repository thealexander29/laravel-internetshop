@extends('layouts.main')

@section('title')
    Страницы сайта
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('pages') }}
@endsection

@section('content')
    @include('entity.index', [
        'entityName'     => 'page',
        'entities'       => $pages,
        'withPagination' => true,
        'values'         => [
            ['title' => 'ID', 'field' => 'id', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Наименование', 'field' => 'title', 'type' => 'show', 'route' => 'page.show', 'with_sort' => true],
            ['title' => 'Код', 'field' => 'code', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Фоновое изображение', 'field' => 'background_image', 'type' => 'image', 'alt' => 'background_image', 'height' => 60],
            ['title' => 'Родительская страница', 'field' => 'parent', 'type' => 'entity', 'route' => 'page.show', 'with_sort' => true, 'sort' => 'parent_id'],
            ['title' => 'Дата создания', 'field' => 'created_at', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Дата изменения', 'field' => 'updated_at', 'type' => 'text', 'with_sort' => true],
        ],
    ])
@endsection
