@extends('layouts.main')

@section('title')
    Редактировать цвет
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('edit_color', $color) }}
@endsection

@section('content')
    <form action="{{ route('color.update', $color->id) }}" method="post">
        @csrf
        @method('patch')
        <div class="mb-3">
            <input type="text" name="title" class="form-control" placeholder="Наименование" value="{{ $color->title }}">
        </div>
        <div class="mb-3">
            <input type="submit" class="btn btn-primary" value="Редактировать">
        </div>
    </form>
@endsection
