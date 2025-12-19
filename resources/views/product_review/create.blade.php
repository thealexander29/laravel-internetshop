@extends('layouts.main')

@section('title')
    Добавить отзыв на продукт
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('create_product_review') }}
@endsection

@section('form_data')
    @include('input.hidden', ['name' => 'user_id', 'value' => $user->id])
    @include('input.entity', ['name' => 'product_id', 'placeholder' => 'Выберите продукт', 'values' => $products])
    @include('input.number', ['name' => 'rating', 'placeholder' => 'Рейтинг', 'min' => 1, 'max' => 5])
    @include('input.text', ['name' => 'user_name', 'placeholder' => 'Имя автора'])
    @include('input.text', ['name' => 'title', 'placeholder' => 'Заголовок'])
    @include('input.textarea', ['name' => 'review', 'placeholder' => 'Текст отзыва'])
    @include('input.checkbox', ['name' => 'active', 'placeholder' => 'Активность'])
@endsection

@section('content')
    @include('entity.create', ['entityName' => 'product_review'])
@endsection
