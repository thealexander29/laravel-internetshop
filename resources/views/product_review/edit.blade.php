@extends('layouts.main')

@section('title')
    Редактировать отзыв на продукт
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('edit_product_review', $productReview) }}
@endsection

@section('form_data')
    @include('input.text', ['name' => '', 'disabled' => 'disabled', 'value' => $productReview->product->title])
    @include('input.number', ['name' => 'rating', 'placeholder' => 'Рейтинг', 'min' => 1, 'max' => 5, 'entity' => $productReview])
    @include('input.text', ['name' => 'user_name', 'placeholder' => 'Имя автора', 'entity' => $productReview])
    @include('input.text', ['name' => 'title', 'placeholder' => 'Заголовок', 'entity' => $productReview])
    @include('input.textarea', ['name' => 'review', 'placeholder' => 'Текст отзыва', 'entity' => $productReview])
    @include('input.checkbox', ['name' => 'active', 'placeholder' => 'Активность', 'entity' => $productReview])
@endsection

@section('content')
    @include('entity.edit', ['entityName' => 'product_review', 'entity' => $productReview])
@endsection
