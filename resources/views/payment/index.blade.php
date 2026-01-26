@extends('layouts.main')

@section('title')
    Оплаты
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('payments') }}
@endsection

@section('content')
    @include('entity.index', [
        'entityName'     => 'payment',
        'entities'       => $payments,
        'withPagination' => true,
        'values'         => [
            ['title' => 'ID', 'field' => 'id', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Наименование', 'field' => 'title', 'type' => 'show', 'route' => 'payment.show', 'with_sort' => true],
            ['title' => 'Код', 'field' => 'code', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Дата создания', 'field' => 'created_at', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Дата изменения', 'field' => 'updated_at', 'type' => 'text', 'with_sort' => true],
        ],
    ])
@endsection
