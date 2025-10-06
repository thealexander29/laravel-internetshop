@extends('layouts.main')

@section('title')
    {{ $category->title }}
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('category', $category) }}
@endsection

@section('show_table_body')
    @include('show.text', ['title' => 'ID', 'value' => $category->id])
    @include('show.text', ['title' => 'Наименование', 'value' => $category->title])
@endsection

@section('content')
    @include('page.show', ['entityName' => 'category', 'entity' => $category])
@endsection
