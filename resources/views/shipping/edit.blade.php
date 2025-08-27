@extends('layouts.main')

@section('title')
    Редактировать доставку
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('edit_shipping', $shipping) }}
@endsection

@section('content')
    <form action="{{ route('shipping.update', $shipping->id) }}" method="post">
        @csrf
        @method('patch')
        <input type="hidden" name="shipping_id" value="{{ $shipping->id }}">
        <div class="mb-3">
            <input type="text" name="title" class="form-control" placeholder="Наименование" value="{{ $shipping->title }}">
        </div>
        <div class="mb-3">
            <input type="text" name="code" class="form-control" placeholder="Код" value="{{ $shipping->code }}">
            @error('code')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <input type="submit" class="btn btn-primary" value="Редактировать">
        </div>
    </form>
@endsection
