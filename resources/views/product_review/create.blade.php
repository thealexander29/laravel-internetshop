@extends('layouts.main')

@section('title')
    Добавить отзыв на продукт
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('create_product_review') }}
@endsection

@section('content')
    <form action="{{ route('product_review.store') }}" method="post">
        @csrf
        <input type="hidden" name="user_id" value="{{ $user->id }}">
        <div class="mb-3">
            <select class="form-select" name="product_id">
                <option selected="selected" disabled>Выберите продукт</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}">{{ $product->title }}</option>
                @endforeach
            </select>
            @error('product_id')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <input type="number"
                   name="rating"
                   value="{{ old('rating') }}"
                   class="form-control"
                   placeholder="Рейтинг"
                   min="1"
                   max="5"
            >
            @error('rating')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <input type="text"
                   name="user_name"
                   value="{{ old('user_name') ?? $user->name }}"
                   class="form-control"
                   placeholder="Имя автора"
            >
            @error('user_name')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <input type="text"
                   name="title"
                   class="form-control @error('title') is-invalid @enderror"
                   placeholder="Заголовок"
                   value="{{ old('title') }}"
            >
            @error('title')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <textarea name="review"
                      class="form-control @error('review') is-invalid @enderror"
                      placeholder="Текст отзыва"
            >{{ old('review') }}</textarea>
            @error('review')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <input type="submit" class="btn btn-primary" value="Добавить">
        </div>
    </form>
@endsection
