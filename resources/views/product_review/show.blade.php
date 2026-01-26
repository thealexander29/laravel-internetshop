@extends('layouts.main')

@section('title')
    Отзыв #{{ $productReview->id }}
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('product_review', $productReview) }}
@endsection

@section('show_table_body')
    @include('show.text', ['title' => 'ID', 'value' => $productReview->id])
    @include('show.text', ['title' => 'Заголовок', 'value' => $productReview->title])
    @include('show.entity', ['title' => 'Продукт', 'value' => $productReview->product, 'route' => 'product.show'])
    @can('viewAny', \App\Models\User::class)
        @include('show.entity', ['title' => 'Пользователь', 'value' => $productReview->user, 'route' => 'product.show'])
    @endcan
    @include('show.text', ['title' => 'Имя автора', 'value' => $productReview->user_name])
    @include('show.text', ['title' => 'Рейтинг', 'value' => $productReview->rating])
    @include('show.text', ['title' => 'Активность', 'value' => $productReview->activeTitle])
    @include('show.text', ['title' => 'Текст отзыва', 'value' => $productReview->review])
    @include('show.text', ['title' => 'Дата создания', 'value' => $productReview->created_at])
    @include('show.text', ['title' => 'Дата изменения', 'value' => $productReview->updated_at])
@endsection

@section('content')
    @include('entity.show', ['entityName' => 'product_review', 'entity' => $productReview])
@endsection
