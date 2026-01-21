@extends('layouts.main')

@section('title')
    Подписки
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('subscriptions') }}
@endsection

@section('content')
    @include('entity.index', ['entityName' => 'subscription', 'entities' => $subscriptions, 'values' => [
        ['title' => 'ID', 'field' => 'id', 'type' => 'text'],
        ['title' => 'Email', 'field' => 'email', 'type' => 'text'],
        ['title' => 'Тип подписки', 'field' => 'title', 'type' => 'text'],
    ], 'buttons' => []])
@endsection
