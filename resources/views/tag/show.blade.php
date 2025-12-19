@extends('layouts.main')

@section('title')
    {{ $tag->title }}
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('tag', $tag) }}
@endsection

@section('show_table_body')
    @include('show.text', ['title' => 'ID', 'value' => $tag->id])
    @include('show.text', ['title' => 'Наименование', 'value' => $tag->title])
@endsection

@section('content')
    @include('entity.show', ['entityName' => 'tag', 'entity' => $tag])
@endsection
