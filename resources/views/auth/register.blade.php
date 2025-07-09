@extends('layouts.auth')

@section('title')
    Регистрация
@endsection

@section('content')
    <div class="card">
        <div class="card-body register-card-body">
            <p class="register-box-msg">Регистрация</p>
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="input-group mb-3">
                    <input id="name"
                           type="text"
                           class="form-control @error('name') is-invalid @enderror"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           autocomplete="name"
                           autofocus
                           placeholder="Имя"
                    />
                    <div class="input-group-text"><span class="bi bi-person"></span></div>
                    @error('name')
                    <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="input-group mb-3">
                    <input id="email"
                           type="email"
                           class="form-control @error('email') is-invalid @enderror"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autocomplete="email"
                           placeholder="Email"
                    />
                    <div class="input-group-text"><span class="bi bi-envelope"></span></div>
                    @error('email')
                    <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="input-group mb-3">
                    <input id="password"
                           type="password"
                           class="form-control @error('password') is-invalid @enderror"
                           name="password"
                           required
                           autocomplete="new-password"
                           placeholder="Пароль"
                    />
                    <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
                    @error('password')
                    <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="input-group mb-3">
                    <input id="password-confirm"
                           type="password"
                           class="form-control"
                           name="password_confirmation"
                           required
                           autocomplete="new-password"
                           placeholder="Подтверждение пароля"
                    />
                    <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
                </div>
                <!--begin::Row-->
                <div class="row mb-3">
                    <div class="col-5"></div>
                    <!-- /.col -->
                    <div class="col-7">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
                        </div>
                    </div>
                    <!-- /.col -->
                </div>
                <!--end::Row-->
            </form>
            <p class="mb-0">
                Уже зарегистрированы? <a href="{{ route('login') }}" class="text-center">Авторизуйтесь</a>
            </p>
        </div>
        <!-- /.register-card-body -->
    </div>
@endsection
