@extends('layouts.main')

@section('title')
    Добавить цвет
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('create_color') }}
@endsection

@section('form_data')
    @include('input.text', ['name' => 'title', 'placeholder' => 'Наименование'])
@endsection

@section('content')
    @include('page.create', ['entityName' => 'color'])
@endsection
