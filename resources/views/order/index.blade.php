@extends('layouts.main')

@section('title')
    Заказы
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('orders') }}
@endsection

@section('filter')
    @include('input.text', ['name' => 'id', 'placeholder' => 'ID', 'value' => $data['id'] ?? ''])
    @include('input.text', ['name' => 'user_id', 'placeholder' => 'ID пользователя', 'value' => $data['user_id'] ?? ''])
    @include('input.entity_multiple', ['name' => 'shippings', 'entitiesName' => 'shippings', 'placeholder' => 'Выберите способы доставки', 'values' => $shippings, 'valuesIds' => $data['shippings'] ?? []])
    @include('input.entity_multiple', ['name' => 'payments', 'entitiesName' => 'payments', 'placeholder' => 'Выберите способы оплаты', 'values' => $payments, 'valuesIds' => $data['payments'] ?? []])
    @include('input.select_multiple', ['name' => 'statuses', 'placeholder' => 'Выберите статусы заказа', 'values' => \App\Models\Order::getStatuses(), 'valuesKeys' => $data['statuses'] ?? []])
    @include('input.select_multiple', ['name' => 'payment_statuses', 'placeholder' => 'Выберите статусы оплаты', 'values' => \App\Models\Order::getPaymentStatuses(), 'valuesKeys' => $data['payment_statuses'] ?? []])
    @include('input.number_interval', ['name' => 'totals', 'placeholder' => 'Стоимость заказа', 'values' => $data['totals'] ?? []])
    @include('input.date_interval', ['name' => 'created_at', 'placeholder' => 'Дата создания', 'values' => $data['created_at'] ?? []])
    @include('input.date_interval', ['name' => 'updated_at', 'placeholder' => 'Дата изменения', 'values' => $data['updated_at'] ?? []])
@endsection

@section('content')
    @can('viewAny', \App\Models\User::class)
        @php
            $userField = [
                'title'     => 'Пользователь',
                'field'     => 'user',
                'type'      => 'entity',
                'route'     => 'user.show',
                'with_sort' => true,
                'sort'      => 'user_id',
                ];
        @endphp
    @else
        @php
            $userField = ['title' => 'Пользователь', 'field' => 'user_id', 'type' => 'text', 'with_sort' => true];
        @endphp
    @endcan
    @include('entity.index', [
        'entityName'     => 'order',
        'entities'       => $orders,
        'withFilter'     => true,
        'withPagination' => true,
        'buttons'        => [],
        'values'         => [
            ['title' => 'ID', 'field' => 'id', 'type' => 'show', 'route' => 'order.show', 'with_sort' => true],
            $userField,
            ['title' => 'Способ доставки', 'field' => 'shipping', 'type' => 'entity', 'route' => 'shipping.show', 'with_sort' => true, 'sort' => 'shipping_id'],
            ['title' => 'Способ оплаты', 'field' => 'payment', 'type' => 'entity', 'route' => 'payment.show', 'with_sort' => true, 'sort' => 'payment_id'],
            ['title' => 'Статус заказа', 'field' => 'statusTitle', 'type' => 'text', 'with_sort' => true, 'sort' => 'status'],
            ['title' => 'Статус оплаты', 'field' => 'paymentStatusTitle', 'type' => 'text', 'with_sort' => true, 'sort' => 'payment_status'],
            ['title' => 'Стоимость заказа', 'field' => 'total', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Дата создания', 'field' => 'created_at', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Дата изменения', 'field' => 'updated_at', 'type' => 'text', 'with_sort' => true],
        ],
    ])
@endsection
