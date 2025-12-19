@extends('layouts.main')

@section('title')
    Добавить доставку
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('create_shipping') }}
@endsection

@section('form_data')
    @include('input.text', ['name' => 'title', 'placeholder' => 'Наименование'])
    @include('input.text', ['name' => 'code', 'placeholder' => 'Код'])
@endsection

@section('content')
    @include('entity.create', ['entityName' => 'shipping'])
@endsection
