@extends('layouts.main')

@section('title')
    {{ $group->title }}
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('group', $group) }}
@endsection

@section('show_table_body')
    @include('show.text', ['title' => 'ID', 'value' => $group->id])
    @include('show.text', ['title' => 'Наименование', 'value' => $group->title])
@endsection

@section('content')
    @include('entity.show', ['entityName' => 'group', 'entity' => $group])
@endsection
