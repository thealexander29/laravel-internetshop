@extends('layouts.main')

@section('title')
    {{ $product->title }}
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('product', $product) }}
@endsection

@section('content')
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex p-3">
                <div class="me-3">
                    <a href="{{ route('product.edit', $product->id) }}" class="btn btn-primary">Редактировать</a>
                </div>
                <div>
                    <form action="{{ route('product.delete', $product->id) }}" method="post">
                        @csrf
                        @method('delete')
                        <input type="submit" class="btn btn-danger" value="Удалить">
                    </form>
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <tbody>
                        <tr>
                            <td>ID</td>
                            <td>{{ $product->id }}</td>
                        </tr>
                        <tr>
                            <td>Наименование</td>
                            <td>{{ $product->title }}</td>
                        </tr>
                        <tr>
                            <td>Описание</td>
                            <td>{{ $product->description }}</td>
                        </tr>
                        <tr>
                            <td>Контент</td>
                            <td>{{ $product->content }}</td>
                        </tr>
                        <tr>
                            <td>Цена</td>
                            <td>{{ $product->price }}</td>
                        </tr>
                        <tr>
                            <td>Количество на складе</td>
                            <td>{{ $product->count }}</td>
                        </tr>
                        <tr>
                            <td>Изображение</td>
                            <td>
                                @if($product->preview_image)
                                    <img src="{{ asset("storage/{$product->preview_image}") }}"
                                         alt="preview_image"
                                         width="100px"
                                    >
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>Изображения</td>
                            <td>
                                @if($product->productImages)
                                    @foreach($product->productImages as $productImage)
                                        <img src="{{ asset("storage/{$productImage->file_path}") }}"
                                             alt="product_image"
                                             width="100px"
                                        >
                                    @endforeach
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>Категория</td>
                            @if ($product->category)
                                <td>
                                    <a href="{{ route('category.show', $product->category->id) }}">
                                        {{ $product->category->title }}
                                    </a>
                                </td>
                            @else
                                <td>Не выбрана</td>
                            @endif
                        </tr>
                        <tr>
                            <td>Теги</td>
                            <td>
                                @foreach($product->tags as $tag)
                                    <div>
                                        <a href="{{ route('tag.show', $tag->id) }}">
                                            {{ $tag->title }}
                                        </a>
                                    </div>
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <td>Цвета</td>
                            <td>
                                @foreach($product->colors as $color)
                                    <div>
                                        <a href="{{ route('color.show', $color->id) }}">
                                            {{ $color->title }}
                                        </a>
                                    </div>
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <td>Группа</td>
                            @if ($product->group)
                                <td>
                                    <a href="{{ route('group.show', $product->group->id) }}">
                                        {{ $product->group->title }}
                                    </a>
                                </td>
                            @else
                                <td>Не выбрана</td>
                            @endif
                        </tr>
                    </tbody>
                </table>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
@endsection
