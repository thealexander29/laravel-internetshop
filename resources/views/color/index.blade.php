@extends('layouts.main')

@section('title')
    Цвета
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('colors') }}
@endsection

@section('content')
    @include('entity.index', [
        'entityName'     => 'color',
        'entities'       => $colors,
        'withPagination' => true,
        'values'         => [
            ['title' => 'ID', 'field' => 'id', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Наименование', 'field' => 'title', 'type' => 'show', 'route' => 'color.show', 'with_sort' => true],
            ['title' => 'Значение RGB', 'field' => 'rgb_value', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Дата создания', 'field' => 'created_at', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Дата изменения', 'field' => 'updated_at', 'type' => 'text', 'with_sort' => true],
        ],
    ])
@endsection
