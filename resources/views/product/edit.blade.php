@extends('layouts.main')

@section('title')
    Редактировать продукт
@endsection

@section('content')
    <form action="{{ route('product.update', $product->id) }}" method="post">
        @csrf
        @method('patch')
        <div class="mb-3">
            <input type="text" name="title" class="form-control" placeholder="Наименование" value="{{ $product->title }}">
        </div>
        <div class="mb-3">
            <input type="submit" class="btn btn-primary" value="Редактировать">
        </div>
    </form>
@endsection
