@extends('layouts.main')

@section('title')
    Категории
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('categories') }}
@endsection

@section('content')
    @include('page.index', ['entityName' => 'category', 'entities' => $categories, 'values' => [
        ['title' => 'ID', 'field' => 'id', 'type' => 'text'],
        ['title' => 'Наименование', 'field' => 'title', 'type' => 'show', 'route' => 'category.show'],
    ]])
@endsection
