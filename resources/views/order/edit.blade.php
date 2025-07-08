@extends('layouts.main')

@section('title')
    Редактировать заказ
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('edit_order', $order) }}
@endsection

@section('content')
    <form action="{{ route('order.update', $order->id) }}" method="post">
        @csrf
        @method('patch')
        <div class="mb-3">
            <div>Статус оплаты</div>
            <input type="text"
                   name="payment_status"
                   class="form-control"
                   placeholder="Статус оплаты"
                   value="{{ $order->payment_status }}"
            >
        </div>
        <div class="mb-3">
            <input type="submit" class="btn btn-primary" value="Редактировать">
        </div>
    </form>
@endsection
