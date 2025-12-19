@extends('layouts.main')

@section('title')
    Редактировать категорию
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('edit_category', $category) }}
@endsection

@section('form_data')
    @include('input.hidden', ['name' => 'category_id', 'value' => $category->id])
    @include('input.text', ['name' => 'title', 'placeholder' => 'Наименование', 'entity' => $category])
    @include('input.text', ['name' => 'code', 'placeholder' => 'Код', 'entity' => $category])
    @include('input.file', ['name' => 'preview_image', 'placeholder' => 'Изображение', 'type' => 'image', 'entity' => $category])
    @include('input.file', ['name' => 'background_image', 'placeholder' => 'Фоновое изображение', 'type' => 'image', 'entity' => $category])
    @include('input.checkbox', ['name' => 'active', 'placeholder' => 'Активность', 'entity' => $category])
    @include('input.number', ['name' => 'sort', 'placeholder' => 'Сортировка', 'entity' => $category])
    @include('input.entity', ['name' => 'parent_id', 'placeholder' => 'Выберите родительскую категорию', 'values' => $categories, 'entity' => $category])
@endsection

@section('content')
    @include('entity.edit', ['entityName' => 'category', 'entity' => $category])
@endsection
