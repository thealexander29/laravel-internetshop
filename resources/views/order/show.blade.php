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
                    @if ($order->canEdit)
                        <div class="me-3">
                            <a href="{{ route('order.edit', $order->id) }}" class="btn btn-primary">Редактировать</a>
                        </div>
                    @endif
                    @if ($order->canNext)
                        <div class="me-3">
                            <form action="{{ route('order.status.next', $order->id) }}" method="post">
                                @csrf
                                @method('patch')
                                <input type="submit" class="btn btn-success" value="Продвинуть">
                            </form>
                        </div>
                    @endif
                    @if ($order->canComplete)
                        <div class="me-3">
                            <form action="{{ route('order.status.complete', $order->id) }}" method="post">
                                @csrf
                                @method('patch')
                                <input type="submit" class="btn btn-warning" value="Завершить">
                            </form>
                        </div>
                    @endif
                    @if ($order->canReset)
                        <div class="me-3">
                            <form action="{{ route('order.status.reset', $order->id) }}" method="post">
                                @csrf
                                @method('patch')
                                <input type="submit" class="btn btn-secondary" value="Перезапустить">
                            </form>
                        </div>
                    @endif
                    @if ($order->canCancel)
                        <div class="me-3">
                            <form action="{{ route('order.status.cancel', $order->id) }}" method="post">
                                @csrf
                                @method('patch')
                                <input type="submit" class="btn btn-danger" value="Отменить">
                            </form>
                        </div>
                    @endif
                    @if ($order->canPay)
                        <div class="me-3">
                            <form action="{{ route('order.payment_status.pay', $order->id) }}" method="post">
                                @csrf
                                @method('patch')
                                <input type="submit" class="btn btn-success" value="Принять оплату">
                            </form>
                        </div>
                    @endif
                    @if ($order->canRefund)
                        <div class="me-3">
                            <form action="{{ route('order.payment_status.refund', $order->id) }}" method="post">
                                @csrf
                                @method('patch')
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
                        @if($order->isValid === false)
                            <tr>
                                <td class="text-danger"><strong>Заказ невалидный</strong></td>
                                <td class="text-danger"><strong>{{ $order->error }}</strong></td>
                            </tr>
                        @endif
                        <tr>
                            <td>ID</td>
                            <td>{{ $order->id }}</td>
                        </tr>
                        <tr>
                            <td>Пользователь</td>
                            <td>
                                @can('viewAny', \App\Models\User::class)
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th scope="col">ID</th>
                                                <th scope="col">Имя</th>
                                                <th scope="col">Фамилия</th>
                                                <th scope="col">Отчество</th>
                                                <th scope="col">Email</th>
                                                <th scope="col">Адрес</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <a href="{{ route('user.show', $order->user->id) }}">{{ $order->user->id }}</a>
                                                </td>
                                                <td>{{ $order->contact?->name }}</td>
                                                <td>{{ $order->contact?->surname }}</td>
                                                <td>{{ $order->contact?->patronymic }}</td>
                                                <td>{{ $order->contact?->email }}</td>
                                                <td>{{ $order->contact?->address }}</td>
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
                                    <thead>
                                        <tr>
                                            <th scope="col">ID</th>
                                            <th scope="col">Название</th>
                                            <th scope="col">Цена</th>
                                            <th scope="col">Количество</th>
                                            <th scope="col">Итого</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($order->products as $orderProduct)
                                            <tr>
                                                <td>
                                                    <a href="{{ route('product.show', $orderProduct->product_id) }}">
                                                        {{ $orderProduct->product_id }}
                                                    </a>
                                                </td>
                                                <td>{{ $orderProduct->title }}</td>
                                                <td>{{ $orderProduct->price }}</td>
                                                <td>{{ $orderProduct->quantity }}</td>
                                                <td>{{ $orderProduct->price_total }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td>Способ доставки</td>
                            <td>{{ $order->shippingTitle }}</td>
                        </tr>
                        <tr>
                            <td>Способ оплаты</td>
                            <td>{{ $order->paymentTitle }}</td>
                        </tr>
                        <tr>
                            <td>Статус заказа</td>
                            <td>{{ $order->statusTitle }}</td>
                        </tr>
                        <tr>
                            <td>Статус оплаты</td>
                            <td>{{ $order->paymentStatusTitle }}</td>
                        </tr>
                        <tr>
                            <td>Стоимость товаров</td>
                            <td>{{ $order->subTotal }}</td>
                        </tr>
                        <tr>
                            <td>Стоимость доставки</td>
                            <td>{{ $order->shippingCost }}</td>
                        </tr>
                        <tr>
                            <td>Стоимость заказа</td>
                            <td>{{ $order->total_price }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
@endsection
