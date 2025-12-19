@extends('layouts.main')

@section('title')
    Добавить оплату
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('create_payment') }}
@endsection

@section('form_data')
    @include('input.text', ['name' => 'title', 'placeholder' => 'Наименование'])
    @include('input.text', ['name' => 'code', 'placeholder' => 'Код'])
@endsection

@section('content')
    @include('entity.create', ['entityName' => 'payment'])
@endsection
