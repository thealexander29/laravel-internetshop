@extends('layouts.main')

@section('title')
    Редактировать категорию
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('edit_category', $category) }}
@endsection

@section('form_data')
    @include('input.hidden', ['name' => 'category_id', 'value' => $category->id])
    @include('input.text', ['name' => 'title', 'placeholder' => 'Наименование', 'entity' => $category])
@endsection

@section('content')
    @include('page.edit', ['entityName' => 'category', 'entity' => $category])
@endsection
