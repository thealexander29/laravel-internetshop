@extends('layouts.main')

@section('title')
    {{ $color->title }}
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('color', $color) }}
@endsection

@section('show_table_body')
    @include('show.text', ['title' => 'ID', 'value' => $color->id])
    @include('show.text', ['title' => 'Наименование', 'value' => $color->title])
    @include('show.text', ['title' => 'Значение RGB', 'value' => $color->rgb_value])
    @include('show.text', ['title' => 'Дата создания', 'value' => $color->created_at])
    @include('show.text', ['title' => 'Дата изменения', 'value' => $color->updated_at])
@endsection

@section('content')
    @include('entity.show', ['entityName' => 'color', 'entity' => $color])
@endsection
