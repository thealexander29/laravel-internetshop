@extends('layouts.main')

@section('title')
    Редактировать группу
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('edit_group', $group) }}
@endsection

@section('form_data')
    @include('input.hidden', ['name' => 'group_id', 'value' => $group->id])
    @include('input.text', ['name' => 'title', 'placeholder' => 'Наименование', 'entity' => $group])
@endsection

@section('content')
    @include('entity.edit', ['entityName' => 'group', 'entity' => $group])
@endsection
