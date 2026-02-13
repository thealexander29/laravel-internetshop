@extends('layouts.main')

@section('title')
    Рассылки
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('mails') }}
@endsection

@section('filter')
    @include('input.text', ['name' => 'id', 'placeholder' => 'ID', 'value' => $data['id'] ?? ''])
    @include('input.text', ['name' => 'title', 'placeholder' => 'Заголовок', 'value' => $data['title'] ?? ''])
    @include('input.entity_multiple', ['name' => 'subscription_types', 'entitiesName' => 'subscriptionTypes', 'placeholder' => 'Выберите типы подписки', 'values' => $subscriptionTypes, 'valuesIds' => $data['subscription_types'] ?? []])
    @include('input.date_interval', ['name' => 'send_at', 'placeholder' => 'Дата желаемой отправки', 'values' => $data['send_at'] ?? []])
    @include('input.date_interval', ['name' => 'sent_at', 'placeholder' => 'Дата отправки', 'values' => $data['sent_at'] ?? []])
    @include('input.date_interval', ['name' => 'created_at', 'placeholder' => 'Дата создания', 'values' => $data['created_at'] ?? []])
    @include('input.date_interval', ['name' => 'updated_at', 'placeholder' => 'Дата изменения', 'values' => $data['updated_at'] ?? []])
@endsection

@section('content')
    @include('entity.index', [
        'entityName'     => 'mail',
        'entities'       => $mails,
        'withFilter'     => true,
        'withPagination' => true,
        'values'         => [
            ['title' => 'ID', 'field' => 'id', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Заголовок', 'field' => 'title', 'type' => 'show', 'route' => 'mail.show', 'with_sort' => true],
            ['title' => 'Тип подписки', 'field' => 'subscriptionType', 'type' => 'entity', 'route' => 'subscription_type.show', 'with_sort' => true, 'sort' => 'subscription_type_id'],
            ['title' => 'Дата желаемой отправки', 'field' => 'send_at', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Дата отправки', 'field' => 'sent_at', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Дата создания', 'field' => 'created_at', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Дата изменения', 'field' => 'updated_at', 'type' => 'text', 'with_sort' => true],
        ],
    ])
@endsection
