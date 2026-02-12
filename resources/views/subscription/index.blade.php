@extends('layouts.main')

@section('title')
    Подписки
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('subscriptions') }}
@endsection

@section('filter')
    @include('input.text', ['name' => 'id', 'placeholder' => 'ID', 'value' => $data['id'] ?? ''])
    @include('input.text', ['name' => 'email', 'placeholder' => 'Email', 'value' => $data['email'] ?? ''])
    @include('input.select_multiple', ['name' => 'types', 'placeholder' => 'Выберите типы подписки', 'values' => \App\Models\Subscription::getTypes(), 'valuesKeys' => $data['types'] ?? []])
    @include('input.date_interval', ['name' => 'created_at', 'placeholder' => 'Дата создания', 'values' => $data['created_at'] ?? []])
    @include('input.date_interval', ['name' => 'updated_at', 'placeholder' => 'Дата изменения', 'values' => $data['updated_at'] ?? []])
@endsection

@section('content')
    @include('entity.index', [
        'entityName'     => 'subscription',
        'entities'       => $subscriptions,
        'withFilter'     => true,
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
