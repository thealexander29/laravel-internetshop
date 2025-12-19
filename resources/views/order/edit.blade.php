@extends('layouts.main')

@section('title')
    Редактировать заказ
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('edit_order', $order) }}
@endsection

@section('form_data')
    @include('input.entity', ['name' => 'shipping_id', 'placeholder' => 'Выберите метод доставки', 'values' => $shippings, 'entity' => $order])
    @include('input.entity', ['name' => 'payment_id', 'placeholder' => 'Выберите метод оплаты', 'values' => $payments, 'entity' => $order])
    @include('input.text', ['name' => 'contact_address', 'placeholder' => 'Контактный адрес', 'value' => $order->contact?->address])
@endsection

@section('content')
    @include('entity.edit', ['entityName' => 'order', 'entity' => $order])
@endsection
