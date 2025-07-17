@extends('layouts.main')

@section('title')
    Заказы
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('orders') }}
@endsection

@section('content')
    <div class="col-12">
        <div class="card">
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Пользователь</th>
                            <th>Продукты</th>
                            <th>Стоимость заказа</th>
                            <th>Статус оплаты</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td><a href="{{ route('order.show', $order->id) }}">{{ $order->id }}</a></td>
                                <td>
                                    @can('viewAny', \App\Models\User::class)
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th scope="col">ID</th>
                                                    <th scope="col">Имя</th>
                                                    <th scope="col">Email</th>
                                                    <th scope="col">Адрес</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <a href="{{ route('user.show', $order->user->id) }}">{{ $order->user->id }}</a>
                                                    </td>
                                                    <td>{{ $order->user->name }}</td>
                                                    <td>{{ $order->user->email }}</td>
                                                    <td>{{ $order->user->address }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    @else
                                        {{ $order->user->id }}
                                    @endcan
                                </td>
                                <td>
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th scope="col">ID</th>
                                                <th scope="col">Название</th>
                                                <th scope="col">Цена</th>
                                                <th scope="col">Количество</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($order->getOrderProducts() as $orderProduct)
                                                <tr>
                                                    <td>
                                                        <a href="{{ route('product.show', $orderProduct->id) }}">
                                                            {{ $orderProduct->id }}
                                                        </a>
                                                    </td>
                                                    <td>{{ $orderProduct->title }}</td>
                                                    <td>{{ $orderProduct->price }}</td>
                                                    <td>{{ $orderProduct->qty }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </td>
                                <td>{{ $order->total_price }}</td>
                                <td>{{ $order->payment_status }}</td>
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
