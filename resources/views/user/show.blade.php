@extends('layouts.main')

@section('title')
    Пользователь #{{ $user->id }}
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('user', $user) }}
@endsection

@section('show_table_body')
    @include('show.text', ['title' => 'ID', 'value' => $user->id])
    @include('show.text', ['title' => 'Имя', 'value' => $user->name])
    @include('show.text', ['title' => 'Фамилия', 'value' => $user->surname])
    @include('show.text', ['title' => 'Отчество', 'value' => $user->patronymic])
    @include('show.text', ['title' => 'Email', 'value' => $user->email])
    @include('show.text', ['title' => 'Возраст', 'value' => $user->age])
    @include('show.text', ['title' => 'Пол', 'value' => $user->genderTitle])
    @include('show.text', ['title' => 'Адрес', 'value' => $user->address])
    @include('show.text', ['title' => 'Роль', 'value' => $user->role])
    @include('show.text', ['title' => 'Баланс', 'value' => $user->balance])
    @include('show.text', ['title' => 'Подписки', 'value' => $user->subscriptionTitles])
    @include('show.text', ['title' => 'Дата регистрации', 'value' => $user->created_at])
    @include('show.text', ['title' => 'Дата изменения', 'value' => $user->updated_at])
    @include('show.text', ['title' => 'Дата верификации', 'value' => $user->email_verified_at])
    @include('show.link', ['title' => 'Заказы', 'value' => $user->orders->count(), 'route' => 'order.index', 'query' => ['user_id' => $user->id]])
    @include('show.link', ['title' => 'Отзывы', 'value' => $user->productReviews->count(), 'route' => 'product_review.index', 'query' => ['user_id' => $user->id]])
@endsection

@section('content')
    @include('entity.show', ['entityName' => 'user', 'entity' => $user, 'withPolicy' => true])
@endsection
