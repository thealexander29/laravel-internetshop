@extends('layouts.main')

@section('title')
    Редактировать тип подписки
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('edit_subscription_type', $subscriptionType) }}
@endsection

@section('form_data')
    @include('input.hidden', ['name' => 'subscription_type_id', 'value' => $subscriptionType->id])
    @include('input.text', ['name' => 'title', 'placeholder' => 'Наименование', 'entity' => $subscriptionType])
    @include('input.text', ['name' => 'code', 'placeholder' => 'Код', 'entity' => $subscriptionType])
@endsection

@section('content')
    @include('entity.edit', ['entityName' => 'subscription_type', 'entity' => $subscriptionType])
@endsection
