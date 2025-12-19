@extends('layouts.main')

@section('title')
    Редактировать цвет
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('edit_color', $color) }}
@endsection

@section('form_data')
    @include('input.hidden', ['name' => 'color_id', 'value' => $color->id])
    @include('input.text', ['name' => 'title', 'placeholder' => 'Наименование', 'entity' => $color])
    @include('input.text', ['name' => 'rgb_value', 'placeholder' => 'Значение RGB', 'entity' => $color])
@endsection

@section('content')
    @include('entity.edit', ['entityName' => 'color', 'entity' => $color])
@endsection
