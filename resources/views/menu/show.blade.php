@extends('layouts.main')

@section('title')
    {{ $menu->title }}
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('menu', $menu) }}
@endsection

@section('show_table_body')
    @include('show.text', ['title' => 'ID', 'value' => $menu->id])
    @include('show.text', ['title' => 'Заголовок', 'value' => $menu->title])
    @include('show.text', ['title' => 'Ссылка', 'value' => $menu->url])
    @include('show.text', ['title' => 'Тип меню', 'value' => $menu->type])
    @include('show.text', ['title' => 'Активность', 'value' => $menu->activeTitle])
    @include('show.text', ['title' => 'Сортировка', 'value' => $menu->sort])
    @include('show.entity', ['title' => 'Родительский элемент меню', 'value' => $menu->parent, 'route' => 'menu.show'])
    @include('show.text', ['title' => 'Дата создания', 'value' => $menu->created_at])
    @include('show.text', ['title' => 'Дата изменения', 'value' => $menu->updated_at])
    @include('show.link', ['title' => 'Дочерние элементы меню', 'value' => $menu->children->count(), 'route' => 'menu.index', 'query' => ['parents[]' => $menu->id]])
@endsection

@section('content')
    @include('entity.show', ['entityName' => 'menu', 'entity' => $menu])
@endsection
