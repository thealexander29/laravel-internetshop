@extends('layouts.main')

@section('title')
    Добавить рассылку
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('create_mail') }}
@endsection

@section('form_data')
    @include('input.text', ['name' => 'title', 'placeholder' => 'Заголовок'])
    @include('input.textarea', ['name' => 'content', 'placeholder' => 'Контент'])
    @include('input.entity', ['name' => 'subscription_type_id', 'placeholder' => 'Выберите тип подписки', 'values' => $subscriptionTypes])
    @include('input.datetime', ['name' => 'send_at', 'placeholder' => 'Дата желаемой отправки'])
@endsection

@section('content')
    @include('entity.create', ['entityName' => 'mail'])
@endsection
