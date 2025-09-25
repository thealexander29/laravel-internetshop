@extends('layouts.main')

@section('title')
    Редактировать отзыв на продукт
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('edit_product_review', $productReview) }}
@endsection

@section('content')
    <form action="{{ route('product_review.update', $productReview->id) }}" method="post">
        @csrf
        @method('patch')
        <div class="mb-3">
            <input type="text"
                   value="{{ $productReview->product->title }}"
                   class="form-control"
                   disabled
            >
        </div>
        <div class="mb-3">
            <input type="number"
                   name="rating"
                   value="{{ old('rating') ?? $productReview->rating }}"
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
                   value="{{ old('user_name') ?? $productReview->user_name }}"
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
                   value="{{ old('title') ?? $productReview->title }}"
            >
            @error('title')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <textarea name="review"
                      class="form-control @error('review') is-invalid @enderror"
                      placeholder="Текст отзыва"
            >{{ old('review') ?? $productReview->review }}</textarea>
            @error('review')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <div class="form-check">
                <input class="form-check-input"
                       type="checkbox"
                       name="active"
                       id="active"
                       value="1"
                       {{ $productReview->active ? 'checked' : '' }}
                >
                <label class="form-check-label" for="active">
                    Активность
                </label>
            </div>
            @error('active')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <input type="submit" class="btn btn-primary" value="Редактировать">
        </div>
    </form>
@endsection
