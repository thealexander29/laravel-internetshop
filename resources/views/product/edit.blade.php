@extends('layouts.main')

@section('title')
    Редактировать продукт
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('edit_product', $product) }}
@endsection

@section('content')
    <form action="{{ route('product.update', $product->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('patch')
        <div class="mb-3">
            <input type="text"
                   name="title"
                   class="form-control @error('title') is-invalid @enderror"
                   placeholder="Наименование"
                   value="{{ old('title') ?? $product->title }}"
            >
            @error('title')
            <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <input type="text"
                   name="description"
                   class="form-control @error('description') is-invalid @enderror"
                   placeholder="Описание"
                   value="{{ old('description') ?? $product->description }}"
            >
            @error('description')
            <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <textarea name="content"
                      class="form-control @error('content') is-invalid @enderror"
                      placeholder="Контент"
            >{{ old('content') ?? $product->content }}</textarea>
            @error('content')
            <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <input type="text"
                   name="price"
                   class="form-control @error('price') is-invalid @enderror"
                   placeholder="Цена"
                   value="{{ old('price') ?? $product->price }}"
            >
            @error('price')
            <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <input type="text"
                   name="count"
                   class="form-control @error('count') is-invalid @enderror"
                   placeholder="Количество на складе"
                   value="{{ old('count') ?? $product->count }}"
            >
            @error('count')
            <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <div class="input-group">
                <input type="file"
                       class="form-control @error('preview_image') is-invalid @enderror"
                       id="preview_image"
                       name="preview_image"
                       value="{{ old('preview_image') }}"
                >
                <label class="input-group-text" for="preview_image">Изображение</label>
            </div>
            @error('preview_image')
            <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            @for($i = 1; $i <= 3; ++$i)
                <div class="input-group">
                    <input type="file"
                           class="form-control"
                           id="product_images{{ $i }}"
                           name="product_images[]"
                    >
                    <label class="input-group-text" for="product_images{{ $i }}">Изображение {{ $i }}</label>
                </div>
            @endfor
        </div>
        <div class="mb-3">
            <select class="form-select" name="category_id">
                <option {{ empty($product->category_id) ? 'selected' : '' }} disabled>Выберите категорию</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                            {{ $category->id === $product->category_id ? 'selected' : '' }}
                    >{{ $category->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Выберите тег</label>
            <select class="form-select" multiple="" name="tags[]">
                @foreach($tags as $tag)
                    <option value="{{ $tag->id }}"
                            {{ $product->tags->contains($tag) ? ' selected' : '' }}
                    >{{ $tag->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Выберите цвет</label>
            <select class="form-select" multiple="" name="colors[]">
                @foreach($colors as $color)
                    <option value="{{ $color->id }}"
                            {{ $product->colors->contains($color) ? ' selected' : '' }}
                    >{{ $color->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <select class="form-select" name="group_id">
                <option {{ empty($product->group_id) ? 'selected' : '' }} disabled>Выберите группу</option>
                @foreach($groups as $group)
                    <option value="{{ $group->id }}"
                        {{ $group->id === $product->group_id ? 'selected' : '' }}
                    >{{ $group->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <input type="submit" class="btn btn-primary" value="Редактировать">
        </div>
    </form>
@endsection
