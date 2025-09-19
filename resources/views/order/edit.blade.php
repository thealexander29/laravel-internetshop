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
            <select class="form-select" name="shipping_id">
                <option {{ empty($order->shipping_id) ? 'selected' : '' }} disabled>Выберите метод доставки</option>
                @foreach($shippings as $shipping)
                    <option value="{{ $shipping->id }}"
                        {{ $shipping->id === $order->shipping_id ? 'selected' : '' }}
                    >{{ $shipping->title }}</option>
                @endforeach
            </select>
            @error('shipping_id')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <select class="form-select" name="payment_id">
                <option {{ empty($order->payment_id) ? 'selected' : '' }} disabled>Выберите метод оплаты</option>
                @foreach($payments as $payment)
                    <option value="{{ $payment->id }}"
                        {{ $payment->id === $order->payment_id ? 'selected' : '' }}
                    >{{ $payment->title }}</option>
                @endforeach
            </select>
            @error('payment_id')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <input type="text"
                   name="contact_address"
                   class="form-control @error('contact_address') is-invalid @enderror"
                   placeholder="Контактный адрес"
                   value="{{ old('contact_address') ?? $order->contact?->address }}"
            >
            @error('contact_address')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <input type="submit" class="btn btn-primary" value="Редактировать">
        </div>
    </form>
@endsection
