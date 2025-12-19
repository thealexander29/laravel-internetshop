@extends('layouts.main')

@section('title')
    Группы
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('groups') }}
@endsection

@section('content')
    @include('entity.index', ['entityName' => 'group', 'entities' => $groups, 'values' => [
        ['title' => 'ID', 'field' => 'id', 'type' => 'text'],
        ['title' => 'Наименование', 'field' => 'title', 'type' => 'show', 'route' => 'group.show'],
    ]])
@endsection
