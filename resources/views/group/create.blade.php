@extends('layouts.main')

@section('title')
    Добавить группу
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('create_group') }}
@endsection

@section('content')
    <form action="{{ route('group.store') }}" method="post">
        @csrf
        <div class="mb-3">
            <input type="text" name="title" class="form-control" placeholder="Наименование">
        </div>
        <div class="mb-3">
            <input type="submit" class="btn btn-primary" value="Добавить">
        </div>
    </form>
@endsection
