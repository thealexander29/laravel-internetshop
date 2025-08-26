@extends('layouts.main')

@section('title')
    Доставки
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('shippings') }}
@endsection

@section('content')
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <a href="{{ route('shipping.create') }}" class="btn btn-primary">Добавить</a>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Код</th>
                        <th>Наименование</th>
                    </tr>
                    </thead>
                    <tbody>
                        @foreach($shippings as $shipping)
                            <tr>
                                <td>{{ $shipping->id }}</td>
                                <td><a href="{{ route('shipping.show', $shipping->id) }}">{{ $shipping->code }}</a></td>
                                <td><a href="{{ route('shipping.show', $shipping->id) }}">{{ $shipping->title }}</a></td>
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
