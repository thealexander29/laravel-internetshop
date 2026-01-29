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
    @include('show.text', ['title' => 'Дата создания', 'value' => $group->created_at])
    @include('show.text', ['title' => 'Дата изменения', 'value' => $group->updated_at])
    @include('show.link', ['title' => 'Продукты', 'value' => $group->products->count(), 'route' => 'product.index', 'query' => ['groups[]' => $group->id]])
@endsection

@section('content')
    @include('entity.show', ['entityName' => 'group', 'entity' => $group])
@endsection
