@extends('layouts.main')

@section('title')
    Добавить баннер
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('create_banner') }}
@endsection

@section('form_data')
    @include('input.text', ['name' => 'title', 'placeholder' => 'Заголовок'])
    @include('input.file', ['name' => 'image', 'placeholder' => 'Изображение', 'type' => 'image'])
    @include('input.textarea', ['name' => 'content', 'placeholder' => 'Контент'])
    @include('input.text', ['name' => 'button_text', 'placeholder' => 'Текст кнопки'])
    @include('input.text', ['name' => 'button_url', 'placeholder' => 'Ссылка на кнопке'])
    @include('input.entity', ['name' => 'product_id', 'placeholder' => 'Выберите продукт', 'values' => $products])
    @include('input.entity', ['name' => 'category_id', 'placeholder' => 'Выберите категорию', 'values' => $categories])
    @include('input.select', ['name' => 'type', 'placeholder' => 'Тип баннера', 'values' => \App\Models\Banner::getTypes()])
    @include('input.checkbox', ['name' => 'active', 'placeholder' => 'Активность'])
    @include('input.number', ['name' => 'sort', 'placeholder' => 'Сортировка'])
@endsection

@section('content')
    @include('entity.create', ['entityName' => 'banner'])
@endsection
