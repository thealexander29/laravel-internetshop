@extends('layouts.main')

@section('title')
    Редактировать элемент меню
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('edit_menu', $menu) }}
@endsection

@section('form_data')
    @include('input.hidden', ['name' => 'menu_id', 'value' => $menu->id])
    @include('input.text', ['name' => 'title', 'placeholder' => 'Заголовок', 'entity' => $menu])
    @include('input.text', ['name' => 'url', 'placeholder' => 'Ссылка', 'entity' => $menu])
    @include('input.select', ['name' => 'type', 'placeholder' => 'Тип меню', 'values' => \App\Models\Menu::getTypes(), 'entity' => $menu])
    @include('input.checkbox', ['name' => 'active', 'placeholder' => 'Активность', 'entity' => $menu])
    @include('input.number', ['name' => 'sort', 'placeholder' => 'Сортировка', 'entity' => $menu])
    @include('input.entity', ['name' => 'parent_id', 'placeholder' => 'Выберите родительский элемент меню', 'values' => $menus, 'entity' => $menu])
@endsection

@section('content')
    @include('entity.edit', ['entityName' => 'menu', 'entity' => $menu])
@endsection
