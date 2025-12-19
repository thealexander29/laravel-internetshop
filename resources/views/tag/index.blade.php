@extends('layouts.main')

@section('title')
    Теги
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('tags') }}
@endsection

@section('content')
    @include('entity.index', ['entityName' => 'tag', 'entities' => $tags, 'values' => [
        ['title' => 'ID', 'field' => 'id', 'type' => 'text'],
        ['title' => 'Наименование', 'field' => 'title', 'type' => 'show', 'route' => 'tag.show'],
    ]])
@endsection
