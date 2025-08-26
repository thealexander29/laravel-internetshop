@extends('layouts.main')

@section('title')
    {{ $payment->title }}
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('payment', $payment) }}
@endsection

@section('content')
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex p-3">
                <div class="me-3">
                    <a href="{{ route('payment.edit', $payment->id) }}" class="btn btn-primary">Редактировать</a>
                </div>
                <div>
                    <form action="{{ route('payment.delete', $payment->id) }}" method="post">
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
                            <td>{{ $payment->id }}</td>
                        </tr>
                        <tr>
                            <td>Код</td>
                            <td>{{ $payment->code }}</td>
                        </tr>
                        <tr>
                            <td>Наименование</td>
                            <td>{{ $payment->title }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
@endsection
