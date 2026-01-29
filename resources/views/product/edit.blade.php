@extends('layouts.main')

@section('title')
    Редактировать продукт
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('edit_product', $product) }}
@endsection

@section('form_data')
    @include('input.hidden', ['name' => 'product_id', 'value' => $product->id])
    @include('input.text', ['name' => 'title', 'placeholder' => 'Наименование', 'entity' => $product])
    @include('input.text', ['name' => 'description', 'placeholder' => 'Описание', 'entity' => $product])
    @include('input.textarea', ['name' => 'content', 'placeholder' => 'Контент', 'entity' => $product])
    @include('input.text', ['name' => 'sku', 'placeholder' => 'SKU', 'entity' => $product])
    @include('input.number', ['name' => 'price', 'placeholder' => 'Цена', 'min' => 0, 'entity' => $product])
    @include('input.number', ['name' => 'old_price', 'placeholder' => 'Старая цена', 'min' => 0, 'entity' => $product])
    @include('input.number', ['name' => 'count', 'placeholder' => 'Количество на складе', 'min' => 0, 'entity' => $product])
    @include('input.checkbox', ['name' => 'new', 'placeholder' => 'Новинка', 'entity' => $product])
    @include('input.checkbox', ['name' => 'hit', 'placeholder' => 'Хит', 'entity' => $product])
    @include('input.checkbox', ['name' => 'active', 'placeholder' => 'Активность', 'entity' => $product])
    @include('input.number', ['name' => 'sort', 'placeholder' => 'Сортировка', 'entity' => $product])
    @include('input.file', ['name' => 'preview_image', 'placeholder' => 'Изображение', 'type' => 'image', 'entity' => $product])
    @include('input.file_multiple', ['name' => 'product_images', 'placeholder' => 'Изображение', 'type' => 'image', 'max' => 3, 'values' => $product->productImages])
    @include('input.entity', ['name' => 'category_id', 'placeholder' => 'Выберите категорию', 'values' => $categories, 'entity' => $product])
    @include('input.entity_multiple', ['name' => 'tag_ids', 'entitiesName' => 'tags', 'placeholder' => 'Выберите теги', 'values' => $tags, 'entity' => $product])
    @include('input.entity_multiple', ['name' => 'color_ids', 'entitiesName' => 'colors', 'placeholder' => 'Выберите цвета', 'values' => $colors, 'entity' => $product])
    @include('input.entity', ['name' => 'group_id', 'placeholder' => 'Выберите группу', 'values' => $groups, 'entity' => $product])
@endsection

@section('content')
    @include('entity.edit', ['entityName' => 'product', 'entity' => $product])
@endsection
