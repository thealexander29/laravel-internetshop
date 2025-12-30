@extends('layouts.auth')

@section('title')
    Авторизация
@endsection

@section('content')
    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">Авторизация</p>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                @include('input.auth.email', ['name' => 'email', 'placeholder' => 'Email'])
                @include('input.auth.password', ['name' => 'password', 'placeholder' => 'Пароль'])
                <div class="row">
                    @include('input.auth.checkbox', ['name' => 'remember', 'placeholder' => 'Запомнить меня'])
                    @include('input.auth.submit', ['value' => 'Войти'])
                </div>
            </form>
        </div>
        <!-- /.login-card-body -->
    </div>
@endsection
