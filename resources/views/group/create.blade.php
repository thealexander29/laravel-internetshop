@extends('layouts.main')

@section('title')
    Добавить группу
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('create_group') }}
@endsection

@section('form_data')
    @include('input.text', ['name' => 'title', 'placeholder' => 'Наименование'])
@endsection

@section('content')
    @include('entity.create', ['entityName' => 'group'])
@endsection
