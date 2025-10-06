@extends('layouts.main')

@section('title')
    {{ $tag->title }}
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('tag', $tag) }}
@endsection

@section('show_table_body')
    @include('show.text', ['title' => 'ID', 'value' => $color->id])
    @include('show.text', ['title' => 'Наименование', 'value' => $color->title])
@endsection

@section('content')
    @include('page.show', ['entityName' => 'color', 'entity' => $color])
@endsection
