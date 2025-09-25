@extends('layouts.main')

@section('title')
    Отзывы на продукты
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('product_reviews') }}
@endsection

@section('content')
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <a href="{{ route('product_review.create') }}" class="btn btn-primary">Добавить</a>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Заголовок</th>
                        <th>Продукт</th>
                        <th>Имя автора</th>
                        <th>Рейтинг</th>
                        <th>Активность</th>
                    </tr>
                    </thead>
                    <tbody>
                        @foreach($productReviews as $productReview)
                            <tr>
                                <td>{{ $productReview->id }}</td>
                                <td>
                                    <a href="{{ route('product_review.show', $productReview->id) }}"
                                    >{{ $productReview->title }}</a>
                                </td>
                                <td>
                                    <a href="{{ route('product.show', $productReview->product_id) }}"
                                    >{{ $productReview->product?->title }}</a>
                                </td>
                                <td>
                                    @can('viewAny', \App\Models\User::class)
                                        <a href="{{ route('user.show', $productReview->user_id) }}"
                                        >{{ $productReview->user_name }}</a>
                                    @else
                                        {{ $productReview->user_name }}
                                    @endcan
                                </td>
                                <td>{{ $productReview->rating }}</td>
                                <td>{{ $productReview->activeTitle }}</td>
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
