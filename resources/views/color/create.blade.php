@extends('layouts.main')

@section('title')
    Добавить цвет
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('create_color') }}
@endsection

@section('form_data')
    @include('input.text', ['name' => 'title', 'placeholder' => 'Наименование'])
    @include('input.text', ['name' => 'rgb_value', 'placeholder' => 'Значение RGB'])
@endsection

@section('content')
    @include('entity.create', ['entityName' => 'color'])
@endsection
