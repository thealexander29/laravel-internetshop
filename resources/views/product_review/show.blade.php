@extends('layouts.main')

@section('title')
    Отзыв #{{ $productReview->id }}
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('product_review', $productReview) }}
@endsection

@section('content')
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex p-3">
                <div class="me-3">
                    <a href="{{ route('product_review.edit', $productReview->id) }}" class="btn btn-primary">Редактировать</a>
                </div>
                <div>
                    <form action="{{ route('product_review.delete', $productReview->id) }}" method="post">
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
                            <td>{{ $productReview->id }}</td>
                        </tr>
                        <tr>
                            <td>Заголовок</td>
                            <td>{{ $productReview->title }}</td>
                        </tr>
                        <tr>
                            <td>Продукт</td>
                            <td>
                                <a href="{{ route('product.show', $productReview->product_id) }}"
                                >{{ $productReview->product?->title }}</a>
                            </td>
                        </tr>
                        <tr>
                            <td>Имя автора</td>
                            <td>
                                @can('viewAny', \App\Models\User::class)
                                    <a href="{{ route('user.show', $productReview->user_id) }}"
                                    >{{ $productReview->user_name }}</a>
                                @else
                                    {{ $productReview->user_name }}
                                @endcan
                            </td>
                        </tr>
                        <tr>
                            <td>Рейтинг</td>
                            <td>{{ $productReview->rating }}</td>
                        </tr>
                        <tr>
                            <td>Активность</td>
                            <td>{{ $productReview->activeTitle }}</td>
                        </tr>
                        <tr>
                            <td>Текст отзыва</td>
                            <td>{{ $productReview->review }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
@endsection
