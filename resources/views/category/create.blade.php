@extends('layouts.main')

@section('title')
    Добавить категорию
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('create_category') }}
@endsection

@section('form_data')
    @include('input.text', ['name' => 'title', 'placeholder' => 'Наименование'])
    @include('input.text', ['name' => 'code', 'placeholder' => 'Код'])
    @include('input.file', ['name' => 'preview_image', 'placeholder' => 'Изображение', 'type' => 'image'])
    @include('input.file', ['name' => 'background_image', 'placeholder' => 'Фоновое изображение', 'type' => 'image'])
    @include('input.checkbox', ['name' => 'active', 'placeholder' => 'Активность'])
    @include('input.number', ['name' => 'sort', 'placeholder' => 'Сортировка'])
    @include('input.entity', ['name' => 'parent_id', 'placeholder' => 'Выберите родительскую категорию', 'values' => $categories])
@endsection

@section('content')
    @include('entity.create', ['entityName' => 'category'])
@endsection
