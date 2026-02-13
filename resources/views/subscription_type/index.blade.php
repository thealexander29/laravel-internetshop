@extends('layouts.main')

@section('title')
    Типы подписки
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('subscription_types') }}
@endsection

@section('content')
    @include('entity.index', [
        'entityName'     => 'subscription_type',
        'entities'       => $subscriptionTypes,
        'withPagination' => true,
        'values'         => [
            ['title' => 'ID', 'field' => 'id', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Наименование', 'field' => 'title', 'type' => 'show', 'route' => 'subscription_type.show', 'with_sort' => true],
            ['title' => 'Код', 'field' => 'code', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Дата создания', 'field' => 'created_at', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Дата изменения', 'field' => 'updated_at', 'type' => 'text', 'with_sort' => true],
        ],
    ])
@endsection
