@extends('layouts.main')

@section('title')
    Редактировать страницу сайта
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('edit_page', $page) }}
@endsection

@section('form_data')
    @include('input.hidden', ['name' => 'page_id', 'value' => $page->id])
    @include('input.text', ['name' => 'title', 'placeholder' => 'Наименование', 'entity' => $page])
    @include('input.text', ['name' => 'code', 'placeholder' => 'Код', 'entity' => $page])
    @include('input.file', ['name' => 'background_image', 'placeholder' => 'Фоновое изображение', 'height' => 60, 'type' => 'image', 'entity' => $page])
    @include('input.entity', ['name' => 'parent_id', 'placeholder' => 'Выберите родительскую страницу', 'values' => $pages, 'entity' => $page])
    @include('input.textarea', ['name' => 'content', 'placeholder' => 'Контент', 'entity' => $page])
@endsection

@section('content')
    @include('entity.edit', ['entityName' => 'page', 'entity' => $page])
@endsection
