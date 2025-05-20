@extends('layouts.main')

@section('title')
    Добавить продукт
@endsection

@section('content')
    <form action="{{ route('product.store') }}" method="post">
        @csrf
        <div class="mb-3">
            <input type="text" name="title" class="form-control" placeholder="Наименование">
        </div>
        <div class="mb-3">
            <input type="text" name="description" class="form-control" placeholder="Описание">
        </div>
        <div class="mb-3">
            <textarea name="content" class="form-control" placeholder="Контент" cols="30" rows="10"></textarea>
        </div>
        <div class="mb-3">
            <input type="text" name="price" class="form-control" placeholder="Цена">
        </div>
        <div class="mb-3">
            <input type="text" name="count" class="form-control" placeholder="Количество на складе">
        </div>
        <div class="mb-3">
            <input type="submit" class="btn btn-primary" value="Добавить">
        </div>
    </form>
@endsection
