@extends('layouts.main')

@section('title')
    Подписки
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('subscriptions') }}
@endsection

@section('content')
    @include('entity.index', [
        'entityName'     => 'subscription',
        'entities'       => $subscriptions,
        'withPagination' => true,
        'buttons'        => [],
        'values'         => [
            ['title' => 'ID', 'field' => 'id', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Email', 'field' => 'email', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Тип подписки', 'field' => 'title', 'type' => 'text', 'with_sort' => true, 'sort' => 'type'],
            ['title' => 'Дата создания', 'field' => 'created_at', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Дата изменения', 'field' => 'updated_at', 'type' => 'text', 'with_sort' => true],
        ],
    ])
@endsection
