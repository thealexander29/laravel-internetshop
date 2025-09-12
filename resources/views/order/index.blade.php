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
                                <td>{{ $order->getShipping()?->title }}</td>
                                <td>{{ $order->getPayment()?->title }}</td>
                                <td>{{ $order->status_info['title'] }}</td>
                                <td>{{ $order->payment_status_info['title'] }}</td>
                                <td>{{ $order->total_price }}</td>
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
