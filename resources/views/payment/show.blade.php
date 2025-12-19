@extends('layouts.main')

@section('title')
    {{ $payment->title }}
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('payment', $payment) }}
@endsection

@section('show_table_body')
    @include('show.text', ['title' => 'ID', 'value' => $payment->id])
    @include('show.text', ['title' => 'Наименование', 'value' => $payment->title])
    @include('show.text', ['title' => 'Код', 'value' => $payment->code])
@endsection

@section('content')
    @include('entity.show', ['entityName' => 'payment', 'entity' => $payment])
@endsection
