@extends('layouts.main')

@section('title')
    {{ $shipping->title }}
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('shipping', $shipping) }}
@endsection

@section('show_table_body')
    @include('show.text', ['title' => 'ID', 'value' => $shipping->id])
    @include('show.text', ['title' => 'Наименование', 'value' => $shipping->title])
    @include('show.text', ['title' => 'Код', 'value' => $shipping->code])
    @include('show.text', ['title' => 'Дата создания', 'value' => $shipping->created_at])
    @include('show.text', ['title' => 'Дата изменения', 'value' => $shipping->updated_at])
    @include('show.link', ['title' => 'Заказы', 'value' => $shipping->orders->count(), 'route' => 'order.index', 'query' => ['shippings[]' => $shipping->id]])
@endsection

@section('content')
    @include('entity.show', ['entityName' => 'shipping', 'entity' => $shipping])
@endsection
