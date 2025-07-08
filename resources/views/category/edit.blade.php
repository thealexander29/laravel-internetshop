@extends('layouts.main')

@section('title')
    Редактировать категорию
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('edit_category', $category) }}
@endsection

@section('content')
    <form action="{{ route('category.update', $category->id) }}" method="post">
        @csrf
        @method('patch')
        <div class="mb-3">
            <input type="text" name="title" class="form-control" placeholder="Наименование" value="{{ $category->title }}">
        </div>
        <div class="mb-3">
            <input type="submit" class="btn btn-primary" value="Редактировать">
        </div>
    </form>
@endsection
