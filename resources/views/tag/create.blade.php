@extends('layouts.main')

@section('title')
    Добавить тег
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('create_tag') }}
@endsection

@section('form_data')
    @include('input.text', ['name' => 'title', 'placeholder' => 'Наименование'])
@endsection

@section('content')
    @include('entity.create', ['entityName' => 'tag'])
@endsection
