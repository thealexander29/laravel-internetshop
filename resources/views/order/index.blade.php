@extends('layouts.main')

@section('title')
    Заказы
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('orders') }}
@endsection

@section('content')
    @include('entity.index', [
        'entityName'     => 'order',
        'entities'       => $orders,
        'withPagination' => true,
        'buttons'        => [],
        'values'         => [
            ['title' => 'ID', 'field' => 'id', 'type' => 'show', 'route' => 'order.show', 'with_sort' => true],
            ['title' => 'Пользователь', 'field' => 'user', 'type' => 'entity', 'route' => 'user.show', 'with_sort' => true, 'sort' => 'user_id'],
            ['title' => 'Способ доставки', 'field' => 'shippingTitle', 'type' => 'text', 'with_sort' => true, 'sort' => 'shipping_id'],
            ['title' => 'Способ оплаты', 'field' => 'paymentTitle', 'type' => 'text', 'with_sort' => true, 'sort' => 'payment_id'],
            ['title' => 'Статус заказа', 'field' => 'statusTitle', 'type' => 'text', 'with_sort' => true, 'sort' => 'status'],
            ['title' => 'Статус оплаты', 'field' => 'paymentStatusTitle', 'type' => 'text', 'with_sort' => true, 'sort' => 'payment_status'],
            ['title' => 'Стоимость заказа', 'field' => 'total', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Дата создания', 'field' => 'created_at', 'type' => 'text', 'with_sort' => true],
            ['title' => 'Дата изменения', 'field' => 'updated_at', 'type' => 'text', 'with_sort' => true],
        ],
    ])
@endsection
