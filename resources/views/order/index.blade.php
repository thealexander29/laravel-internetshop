@extends('layouts.main')

@section('title')
    Заказы
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('orders') }}
@endsection

@section('content')
    @include('page.index', ['entityName' => 'order', 'entities' => $orders, 'values' => [
        ['title' => 'ID', 'field' => 'id', 'type' => 'show', 'route' => 'order.show'],
        ['title' => 'Пользователь', 'field' => 'user', 'type' => 'entity', 'route' => 'user.show'],
        ['title' => 'Способ доставки', 'field' => 'shippingTitle', 'type' => 'text'],
        ['title' => 'Способ оплаты', 'field' => 'paymentTitle', 'type' => 'text'],
        ['title' => 'Статус заказа', 'field' => 'statusTitle', 'type' => 'text'],
        ['title' => 'Статус оплаты', 'field' => 'paymentStatusTitle', 'type' => 'text'],
        ['title' => 'Стоимость заказа', 'field' => 'total_price', 'type' => 'text'],
    ], 'buttons' => []])
@endsection

@section('content2')
    <div class="col-12">
        <div class="card">
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th></th>
                            <th>ID</th>
                            <th>Пользователь</th>
                            <th>Способ доставки</th>
                            <th>Способ оплаты</th>
                            <th>Статус заказа</th>
                            <th>Статус оплаты</th>
                            <th>Стоимость заказа</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td class="{{ $order->isValid ? 'bg-success' : 'bg-danger' }}"></td>
                                <td><a href="{{ route('order.show', $order->id) }}">{{ $order->id }}</a></td>
                                <td>
                                    @can('viewAny', \App\Models\User::class)
                                        <a href="{{ route('user.show', $order->user->id) }}"
                                        >{{ $order->contact ? $order->contact->name : $order->user->id }}</a>
                                    @else
                                        {{ $order->user->id }}
                                    @endcan
                                </td>
                                <td>{{ $order->shippingTitle }}</td>
                                <td>{{ $order->paymentTitle }}</td>
                                <td>{{ $order->statusTitle }}</td>
                                <td>{{ $order->paymentStatusTitle }}</td>
                                <td>{{ $order->total }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
@endsection
