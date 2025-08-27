@extends('layouts.main')

@section('title')
    Добавить доставку
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('create_shipping') }}
@endsection

@section('content')
    <form action="{{ route('shipping.store') }}" method="post">
        @csrf
        <div class="mb-3">
            <input type="text" name="title" class="form-control" placeholder="Наименование">
        </div>
        <div class="mb-3">
            <input type="text" name="code" class="form-control" placeholder="Код">
            @error('code')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <input type="submit" class="btn btn-primary" value="Добавить">
        </div>
    </form>
@endsection
