@extends('layouts.main')

@section('title')
    Продукты
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('products') }}
@endsection

@section('content')
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <a href="{{ route('product.create') }}" class="btn btn-primary">Добавить</a>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Наименование</th>
                        <th>Описание</th>
                        <th>Контент</th>
                        <th>Изображение</th>
                        <th>Цена</th>
                        <th>Количество на складе</th>
                    </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr>
                                <td>{{ $product->id }}</td>
                                <td><a href="{{ route('product.show', $product->id) }}">{{ $product->title }}</a></td>
                                <td>{{ $product->description }}</td>
                                <td>{{ $product->content }}</td>
                                <td>
                                    @if($product->preview_image)
                                        <img src="{{ asset("storage/{$product->preview_image}") }}"
                                             alt="preview_image"
                                             width="100px"
                                        >
                                    @endif
                                </td>
                                <td>{{ $product->price }}</td>
                                <td>{{ $product->count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
@endsection
