@extends('layouts.main')

@section('title')
    Редактировать баннер
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('edit_banner', $banner) }}
@endsection

@section('form_data')
    @include('input.hidden', ['name' => 'banner_id', 'value' => $banner->id])
    @include('input.text', ['name' => 'title', 'placeholder' => 'Заголовок', 'entity' => $banner])
    @include('input.file', ['name' => 'image', 'placeholder' => 'Изображение', 'type' => 'image', 'height' => 60, 'entity' => $banner])
    @include('input.textarea', ['name' => 'content', 'placeholder' => 'Контент', 'entity' => $banner])
    @include('input.text', ['name' => 'button_text', 'placeholder' => 'Текст кнопки', 'entity' => $banner])
    @include('input.text', ['name' => 'button_url', 'placeholder' => 'Ссылка на кнопке', 'entity' => $banner])
    @include('input.entity', ['name' => 'product_id', 'placeholder' => 'Выберите продукт', 'values' => $products, 'entity' => $banner])
    @include('input.entity', ['name' => 'category_id', 'placeholder' => 'Выберите категорию', 'values' => $categories, 'entity' => $banner])
    @include('input.select', ['name' => 'type', 'placeholder' => 'Тип баннера', 'values' => \App\Models\Banner::getTypes(), 'entity' => $banner])
    @include('input.checkbox', ['name' => 'active', 'placeholder' => 'Активность', 'entity' => $banner])
    @include('input.number', ['name' => 'sort', 'placeholder' => 'Сортировка', 'entity' => $banner])
@endsection

@section('content')
    @include('entity.edit', ['entityName' => 'banner', 'entity' => $banner])
@endsection
