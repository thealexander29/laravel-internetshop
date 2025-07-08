@extends('layouts.main')

@section('title')
    Редактировать группу
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('edit_group', $group) }}
@endsection

@section('content')
    <form action="{{ route('group.update', $group->id) }}" method="post">
        @csrf
        @method('patch')
        <div class="mb-3">
            <input type="text" name="title" class="form-control" placeholder="Наименование" value="{{ $group->title }}">
        </div>
        <div class="mb-3">
            <input type="submit" class="btn btn-primary" value="Редактировать">
        </div>
    </form>
@endsection
