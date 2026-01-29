@extends('layouts.main')

@section('title')
    Добавить продукт
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('create_product') }}
@endsection

@section('form_data')
    @include('input.text', ['name' => 'title', 'placeholder' => 'Наименование'])
    @include('input.text', ['name' => 'description', 'placeholder' => 'Описание'])
    @include('input.textarea', ['name' => 'content', 'placeholder' => 'Контент'])
    @include('input.text', ['name' => 'sku', 'placeholder' => 'SKU'])
    @include('input.number', ['name' => 'price', 'placeholder' => 'Цена', 'min' => 0])
    @include('input.number', ['name' => 'old_price', 'placeholder' => 'Старая цена', 'min' => 0])
    @include('input.number', ['name' => 'count', 'placeholder' => 'Количество на складе', 'min' => 0])
    @include('input.checkbox', ['name' => 'new', 'placeholder' => 'Новинка'])
    @include('input.checkbox', ['name' => 'hit', 'placeholder' => 'Хит'])
    @include('input.checkbox', ['name' => 'active', 'placeholder' => 'Активность'])
    @include('input.number', ['name' => 'sort', 'placeholder' => 'Сортировка'])
    @include('input.file', ['name' => 'preview_image', 'placeholder' => 'Изображение', 'type' => 'image'])
    @include('input.file_multiple', ['name' => 'product_images', 'placeholder' => 'Изображение', 'type' => 'image', 'max' => 3])
    @include('input.entity', ['name' => 'category_id', 'placeholder' => 'Выберите категорию', 'values' => $categories])
    @include('input.entity_multiple', ['name' => 'tag_ids', 'entitiesName' => 'tags', 'placeholder' => 'Выберите теги', 'values' => $tags])
    @include('input.entity_multiple', ['name' => 'color_ids', 'entitiesName' => 'colors', 'placeholder' => 'Выберите цвета', 'values' => $colors])
    @include('input.entity', ['name' => 'group_id', 'placeholder' => 'Выберите группу', 'values' => $groups])
@endsection

@section('content')
    @include('entity.create', ['entityName' => 'product'])
@endsection
