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
    @include('input.entity_multiple', ['name' => 'subscription_types', 'entitiesName' => 'subscriptionTypes', 'placeholder' => 'Выберите типы подписки', 'values' => $subscriptionTypes, 'valuesIds' => $data['subscription_types'] ?? []])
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
            ['title' => 'Тип подписки', 'field' => 'subscriptionType', 'type' => 'entity', 'route' => 'subscription_type.show', 'with_sort' => true, 'sort' => 'subscription_type_id'],
            ['title' => 'Дата создания', 'field' => 'created_at', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Дата изменения', 'field' => 'updated_at', 'type' => 'text', 'with_sort' => true],
        ],
    ])
@endsection
