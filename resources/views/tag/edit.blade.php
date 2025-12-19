@extends('layouts.main')

@section('title')
    Редактировать тег
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('edit_tag', $tag) }}
@endsection

@section('form_data')
    @include('input.hidden', ['name' => 'tag_id', 'value' => $tag->id])
    @include('input.text', ['name' => 'title', 'placeholder' => 'Наименование', 'entity' => $tag])
@endsection

@section('content')
    @include('entity.edit', ['entityName' => 'tag', 'entity' => $tag])
@endsection
