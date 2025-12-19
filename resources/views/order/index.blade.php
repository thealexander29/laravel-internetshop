@extends('layouts.main')

@section('title')
    Заказы
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('orders') }}
@endsection

@section('content')
    @include('entity.index', ['entityName' => 'order', 'entities' => $orders, 'values' => [
        ['title' => 'ID', 'field' => 'id', 'type' => 'show', 'route' => 'order.show'],
        ['title' => 'Пользователь', 'field' => 'user', 'type' => 'entity', 'route' => 'user.show'],
        ['title' => 'Способ доставки', 'field' => 'shippingTitle', 'type' => 'text'],
        ['title' => 'Способ оплаты', 'field' => 'paymentTitle', 'type' => 'text'],
        ['title' => 'Статус заказа', 'field' => 'statusTitle', 'type' => 'text'],
        ['title' => 'Статус оплаты', 'field' => 'paymentStatusTitle', 'type' => 'text'],
        ['title' => 'Стоимость заказа', 'field' => 'total_price', 'type' => 'text'],
    ], 'buttons' => []])
@endsection
