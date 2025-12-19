@extends('layouts.main')

@section('title')
    Добавить страницу сайта
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('create_page') }}
@endsection

@section('form_data')
    @include('input.text', ['name' => 'title', 'placeholder' => 'Наименование'])
    @include('input.text', ['name' => 'code', 'placeholder' => 'Код'])
    @include('input.file', ['name' => 'background_image', 'placeholder' => 'Фоновое изображение', 'type' => 'image'])
    @include('input.entity', ['name' => 'parent_id', 'placeholder' => 'Выберите родительскую страницу', 'values' => $pages])
    @include('input.textarea', ['name' => 'content', 'placeholder' => 'Контент'])
@endsection

@section('content')
    @include('entity.create', ['entityName' => 'page'])
@endsection
