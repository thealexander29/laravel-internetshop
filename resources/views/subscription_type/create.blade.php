@extends('layouts.main')

@section('title')
    Добавить тип подписки
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('create_subscription_type') }}
@endsection

@section('form_data')
    @include('input.text', ['name' => 'title', 'placeholder' => 'Наименование'])
    @include('input.text', ['name' => 'code', 'placeholder' => 'Код'])
@endsection

@section('content')
    @include('entity.create', ['entityName' => 'subscription_type'])
@endsection
