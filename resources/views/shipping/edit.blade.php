@extends('layouts.main')

@section('title')
    Редактировать доставку
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('edit_shipping', $shipping) }}
@endsection

@section('form_data')
    @include('input.hidden', ['name' => 'shipping_id', 'value' => $shipping->id])
    @include('input.text', ['name' => 'title', 'placeholder' => 'Наименование', 'entity' => $shipping])
    @include('input.text', ['name' => 'code', 'placeholder' => 'Код', 'entity' => $shipping])
@endsection

@section('content')
    @include('entity.edit', ['entityName' => 'shipping', 'entity' => $shipping])
@endsection
