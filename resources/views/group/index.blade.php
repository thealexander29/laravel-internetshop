@extends('layouts.main')

@section('title')
    Группы
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('groups') }}
@endsection

@section('content')
    @include('entity.index', [
        'entityName'     => 'group',
        'entities'       => $groups,
        'withPagination' => true,
        'values'         => [
            ['title' => 'ID', 'field' => 'id', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Наименование', 'field' => 'title', 'type' => 'show', 'route' => 'group.show', 'with_sort' => true],
            ['title' => 'Дата создания', 'field' => 'created_at', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Дата изменения', 'field' => 'updated_at', 'type' => 'text', 'with_sort' => true],
        ],
    ])
@endsection
