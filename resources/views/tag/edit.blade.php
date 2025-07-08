@extends('layouts.main')

@section('title')
    Редактировать тег
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('edit_tag', $tag) }}
@endsection

@section('content')
    <form action="{{ route('tag.update', $tag->id) }}" method="post">
        @csrf
        @method('patch')
        <div class="mb-3">
            <input type="text" name="title" class="form-control" placeholder="Наименование" value="{{ $tag->title }}">
        </div>
        <div class="mb-3">
            <input type="submit" class="btn btn-primary" value="Редактировать">
        </div>
    </form>
@endsection
