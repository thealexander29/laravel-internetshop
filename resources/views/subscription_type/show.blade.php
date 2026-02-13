@extends('layouts.main')

@section('title')
    {{ $subscriptionType->title }}
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('subscription_type', $subscriptionType) }}
@endsection

@section('show_table_body')
    @include('show.text', ['title' => 'ID', 'value' => $subscriptionType->id])
    @include('show.text', ['title' => 'Наименование', 'value' => $subscriptionType->title])
    @include('show.text', ['title' => 'Код', 'value' => $subscriptionType->code])
    @include('show.text', ['title' => 'Дата создания', 'value' => $subscriptionType->created_at])
    @include('show.text', ['title' => 'Дата изменения', 'value' => $subscriptionType->updated_at])
    @include('show.link', ['title' => 'Подписки', 'value' => $subscriptionType->subscriptions->count(), 'route' => 'subscription.index', 'query' => ['subscription_types[]' => $subscriptionType->id]])
    @include('show.link', ['title' => 'Рассылки', 'value' => $subscriptionType->mails->count(), 'route' => 'mail.index', 'query' => ['subscription_types[]' => $subscriptionType->id]])
@endsection

@section('content')
    @include('entity.show', ['entityName' => 'subscription_type', 'entity' => $subscriptionType])
@endsection
