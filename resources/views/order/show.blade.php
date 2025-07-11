@extends('layouts.main')

@section('title')
    Заказ #{{ $order->id }}
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('order', $order) }}
@endsection

@section('content')
    <div class="col-12">
        <div class="card">
            @can('update', $order)
                <div class="card-header d-flex p-3">
                    <div class="me-3">
                        <a href="{{ route('order.edit', $order->id) }}" class="btn btn-primary">Редактировать</a>
                    </div>
                </div>
            @endcan
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <tbody>
                        <tr>
                            <td>ID</td>
                            <td>{{ $order->id }}</td>
                        </tr>
                        <tr>
                            <td>Пользователь</td>
                            <td>
                                @can('viewAny', \App\Models\User::class)
                                    <table class="table">
                                        <tbody>
                                        <thead>
                                        <tr>
                                            <th scope="col">ID</th>
                                            <th scope="col">Имя</th>
                                            <th scope="col">Email</th>
                                            <th scope="col">Адрес</th>
                                        </tr>
                                        </thead>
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
                        </tr>
                        <tr>
                            <td>Продукты</td>
                            <td>
                                <table class="table">
                                    <tbody>
                                    <thead>
                                    <tr>
                                        <th scope="col">ID</th>
                                        <th scope="col">Название</th>
                                        <th scope="col">Цена</th>
                                        <th scope="col">Количество</th>
                                    </tr>
                                    </thead>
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
                        </tr>
                        <tr>
                            <td>Стоимость заказа</td>
                            <td>{{ $order->total_price }}</td>
                        </tr>
                        <tr>
                            <td>Статус оплаты</td>
                            <td>{{ $order->payment_status }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
@endsection
