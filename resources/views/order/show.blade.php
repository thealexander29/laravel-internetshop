@extends('layouts.main')

@section('title')
    Заказ #{{ $order->id }}
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('order', $order) }}
@endsection

@section('show_table_body')
    @if($order->isValid === false)
        @include('show.text', ['title' => 'Заказ невалидный', 'value' => $order->error, 'classTd' => 'text-danger', 'strong' => true])
    @endif
    @include('show.text', ['title' => 'ID', 'value' => $order->id])
    @can('viewAny', \App\Models\User::class)
        @if($order->contact)
            @include('show.table', ['title' => 'Пользователь', 'entities' => [$order->contact], 'values' => [
                ['title' => 'Пользователь', 'field' => 'name', 'type' => 'show', 'route' => 'user.show', 'value' => $order->user],
                ['title' => 'Имя', 'field' => 'name', 'type' => 'text'],
                ['title' => 'Фамилия', 'field' => 'surname', 'type' => 'text'],
                ['title' => 'Отчество', 'field' => 'patronymic', 'type' => 'text'],
                ['title' => 'Email', 'field' => 'email', 'type' => 'text'],
                ['title' => 'Адрес', 'field' => 'address', 'type' => 'text'],
            ]])
        @else
            @include('show.entity', ['title' => 'Пользователь', 'route' => 'user.show', 'value' => $order->user])
        @endif
    @else
        @include('show.text', ['title' => 'Пользователь', 'value' => $order->user->id])
    @endcan
    @include('show.table', ['title' => 'Продукты', 'entities' => $order->products, 'values' => [
        ['title' => 'ID', 'field' => 'product_id', 'type' => 'text'],
        ['title' => 'Наименование', 'field' => 'title', 'entityKey' => 'product_id', 'type' => 'show', 'route' => 'product.show'],
        ['title' => 'SKU', 'field' => 'sku', 'type' => 'text'],
        ['title' => 'Изображение', 'field' => 'preview_image', 'type' => 'image', 'alt' => 'preview_image'],
        ['title' => 'Цена', 'field' => 'price', 'type' => 'text'],
        ['title' => 'Цена без скидки', 'field' => 'old_price', 'type' => 'text'],
        ['title' => 'Количество', 'field' => 'quantity', 'type' => 'text'],
        ['title' => 'Стоимость', 'field' => 'sub_total', 'type' => 'text'],
        ['title' => 'Скидка', 'field' => 'discount', 'type' => 'text'],
        ['title' => 'Итого', 'field' => 'total', 'type' => 'text'],
    ]])
    @include('show.entity', ['title' => 'Способ доставки', 'route' => 'shipping.show', 'value' => $order->shipping])
    @include('show.entity', ['title' => 'Способ оплаты', 'route' => 'payment.show', 'value' => $order->payment])
    @include('show.text', ['title' => 'Статус заказа', 'value' => $order->statusTitle])
    @include('show.text', ['title' => 'Статус оплаты', 'value' => $order->paymentStatusTitle])
    @include('show.text', ['title' => 'Стоимость товаров', 'value' => $order->sub_total])
    @include('show.text', ['title' => 'Размер скидки', 'value' => $order->discount])
    @include('show.text', ['title' => 'Стоимость доставки', 'value' => $order->delivery])
    @include('show.text', ['title' => 'Стоимость заказа', 'value' => $order->total])
    @include('show.text', ['title' => 'Дата создания', 'value' => $order->created_at])
    @include('show.text', ['title' => 'Дата изменения', 'value' => $order->updated_at])
@endsection

@section('content')
    @can('update', $order)
        @include('entity.show', ['entityName' => 'order', 'entity' => $order, 'withPolicy' => true, 'buttons' => [
            ['name' => 'edit', 'entityName' => 'order', 'entity' => $order, 'condition' => $order->canEdit],
            ['name' => 'patch', 'route' => 'order.status.next', 'value' => 'Продвинуть', 'class' => 'btn-success', 'entityName' => 'order', 'entity' => $order, 'condition' => $order->canNext],
            ['name' => 'patch', 'route' => 'order.status.complete', 'value' => 'Завершить', 'class' => 'btn-warning', 'entityName' => 'order', 'entity' => $order, 'condition' => $order->canComplete],
            ['name' => 'patch', 'route' => 'order.status.reset', 'value' => 'Перезапустить', 'class' => 'btn-secondary', 'entityName' => 'order', 'entity' => $order, 'condition' => $order->canReset],
            ['name' => 'patch', 'route' => 'order.status.cancel', 'value' => 'Отменить', 'class' => 'btn-danger', 'entityName' => 'order', 'entity' => $order, 'condition' => $order->canCancel],
            ['name' => 'patch', 'route' => 'order.payment_status.pay', 'value' => 'Принять оплату', 'class' => 'btn-success', 'entityName' => 'order', 'entity' => $order, 'condition' => $order->canPay],
            ['name' => 'patch', 'route' => 'order.payment_status.refund', 'value' => 'Вернуть оплату', 'class' => 'btn-danger', 'entityName' => 'order', 'entity' => $order, 'condition' => $order->canRefund],
        ]])
    @else
        @include('entity.show', ['entityName' => 'order', 'entity' => $order, 'withPolicy' => true, 'buttons' => []])
    @endcan
@endsection
