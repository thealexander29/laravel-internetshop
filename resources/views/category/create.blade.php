@extends('layouts.main')

@section('title')
    Добавить категорию
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('create_category') }}
@endsection

@section('form_data')
    @include('input.text', ['name' => 'title', 'placeholder' => 'Наименование'])
@endsection

@section('content')
    @include('page.create', ['entityName' => 'category'])
@endsection
