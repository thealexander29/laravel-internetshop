@extends('layouts.main')

@section('title')
    Цвета
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('colors') }}
@endsection

@section('content')
    @include('page.index', ['entityName' => 'color', 'entities' => $colors, 'values' => [
        ['title' => 'ID', 'field' => 'id', 'type' => 'text'],
        ['title' => 'Наименование', 'field' => 'title', 'type' => 'show', 'route' => 'color.show'],
    ]])
@endsection
