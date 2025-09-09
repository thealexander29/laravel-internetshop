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
                    @if ($order->canNext)
                        <div class="me-3">
                            <form action="{{ route('order.status.next', $order->id) }}" method="post">
                                @csrf
                                <input type="submit" class="btn btn-success" value="Продвинуть">
                            </form>
                        </div>
                    @endif
                    @if ($order->canComplete)
                        <div class="me-3">
                            <form action="{{ route('order.status.complete', $order->id) }}" method="post">
                                @csrf
                                <input type="submit" class="btn btn-warning" value="Завершить">
                            </form>
                        </div>
                    @endif
                    @if ($order->canReset)
                        <div class="me-3">
                            <form action="{{ route('order.status.reset', $order->id) }}" method="post">
                                @csrf
                                <input type="submit" class="btn btn-secondary" value="Перезапустить">
                            </form>
                        </div>
                    @endif
                    @if ($order->canCancel)
                        <div class="me-3">
                            <form action="{{ route('order.status.cancel', $order->id) }}" method="post">
                                @csrf
                                <input type="submit" class="btn btn-danger" value="Отменить">
                            </form>
                        </div>
                    @endif
                    @if ($order->canPay)
                        <div class="me-3">
                            <form action="{{ route('order.payment_status.pay', $order->id) }}" method="post">
                                @csrf
                                <input type="submit" class="btn btn-success" value="Принять оплату">
                            </form>
                        </div>
                    @endif
                    @if ($order->canRefund)
                        <div class="me-3">
                            <form action="{{ route('order.payment_status.refund', $order->id) }}" method="post">
                                @csrf
                                <input type="submit" class="btn btn-danger" value="Вернуть оплату">
                            </form>
                        </div>
                    @endif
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
                            <td>Статус заказа</td>
                            <td>{{ $order->status_info['title'] }}</td>
                        </tr>
                        <tr>
                            <td>Статус оплаты</td>
                            <td>{{ $order->payment_status_info['title'] }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
@endsection
