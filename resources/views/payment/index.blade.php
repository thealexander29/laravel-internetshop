@extends('layouts.main')

@section('title')
    Оплаты
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('payments') }}
@endsection

@section('content')
    @include('entity.index', ['entityName' => 'payment', 'entities' => $payments, 'values' => [
        ['title' => 'ID', 'field' => 'id', 'type' => 'text'],
        ['title' => 'Наименование', 'field' => 'title', 'type' => 'show', 'route' => 'payment.show'],
        ['title' => 'Код', 'field' => 'code', 'type' => 'text'],
    ]])
@endsection
