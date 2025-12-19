@extends('layouts.main')

@section('title')
    Редактировать оплату
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('edit_payment', $payment) }}
@endsection

@section('form_data')
    @include('input.hidden', ['name' => 'payment_id', 'value' => $payment->id])
    @include('input.text', ['name' => 'title', 'placeholder' => 'Наименование', 'entity' => $payment])
    @include('input.text', ['name' => 'code', 'placeholder' => 'Код', 'entity' => $payment])
@endsection

@section('content')
    @include('entity.edit', ['entityName' => 'payment', 'entity' => $payment])
@endsection
