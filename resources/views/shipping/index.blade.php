@extends('layouts.main')

@section('title')
    Доставки
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('shippings') }}
@endsection

@section('content')
    @include('entity.index', ['entityName' => 'shipping', 'entities' => $shippings, 'values' => [
        ['title' => 'ID', 'field' => 'id', 'type' => 'text'],
        ['title' => 'Наименование', 'field' => 'title', 'type' => 'show', 'route' => 'shipping.show'],
        ['title' => 'Код', 'field' => 'code', 'type' => 'text'],
    ]])
@endsection
