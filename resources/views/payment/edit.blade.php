@extends('layouts.main')

@section('title')
    Редактировать оплату
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('edit_payment', $payment) }}
@endsection

@section('content')
    <form action="{{ route('payment.update', $payment->id) }}" method="post">
        @csrf
        @method('patch')
        <input type="hidden" name="payment_id" value="{{ $payment->id }}">
        <div class="mb-3">
            <input type="text" name="title" class="form-control" placeholder="Наименование" value="{{ $payment->title }}">
        </div>
        <div class="mb-3">
            <input type="text" name="code" class="form-control" placeholder="Код" value="{{ $payment->code }}">
            @error('code')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <input type="submit" class="btn btn-primary" value="Редактировать">
        </div>
    </form>
@endsection
