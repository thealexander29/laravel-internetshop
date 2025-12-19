@extends('layouts.main')

@section('title')
    Добавить элемент меню
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('create_menu') }}
@endsection

@section('form_data')
    @include('input.text', ['name' => 'title', 'placeholder' => 'Заголовок'])
    @include('input.text', ['name' => 'url', 'placeholder' => 'Ссылка'])
    @include('input.select', ['name' => 'type', 'placeholder' => 'Тип меню', 'values' => \App\Models\Menu::getTypes()])
    @include('input.checkbox', ['name' => 'active', 'placeholder' => 'Активность'])
    @include('input.number', ['name' => 'sort', 'placeholder' => 'Сортировка'])
    @include('input.entity', ['name' => 'parent_id', 'placeholder' => 'Выберите родительский элемент меню', 'values' => $menus])
@endsection

@section('content')
    @include('entity.create', ['entityName' => 'menu'])
@endsection
