@extends('layouts.main')

@section('title')
    Добавить пользователя
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('create_user') }}
@endsection

@section('content')
    <form action="{{ route('user.store') }}" method="post">
        @csrf
        <div class="mb-3">
            <input type="text"
                   name="name"
                   value="{{ old('name') }}"
                   class="form-control"
                   placeholder="Имя"
            >
            @error('name')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <input type="email"
                   name="email"
                   value="{{ old('email') }}"
                   class="form-control"
                   placeholder="Email"
            >
            @error('email')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <input type="password"
                   name="password"
                   value="{{ old('password') }}"
                   class="form-control"
                   placeholder="Пароль"
            >
            @error('password')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <input type="password"
                   name="password_confirmation"
                   value="{{ old('password_confirmation') }}"
                   class="form-control"
                   placeholder="Подтверждение пароля"
            >
        </div>
        <div class="mb-3">
            <input type="text"
                   name="surname"
                   value="{{ old('surname') }}"
                   class="form-control"
                   placeholder="Фамилия"
            >
            @error('surname')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <input type="text"
                   name="patronymic"
                   value="{{ old('patronymic') }}"
                   class="form-control"
                   placeholder="Отчество"
            >
            @error('patronymic')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <input type="number"
                   name="age"
                   value="{{ old('age') }}"
                   class="form-control"
                   placeholder="Возраст"
                   min="0"
            >
            @error('age')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <input type="text"
                   name="address"
                   value="{{ old('address') }}"
                   class="form-control"
                   placeholder="Адрес"
            >
            @error('address')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <select name="gender"
                    class="custom-select form-control-border"
                    id="gender"
            >
                <option disabled selected>Пол</option>
                @foreach(\App\Models\User::getGenders() as $genderKey => $genderTitle)
                    <option {{ (int)old('gender') === $genderKey ? 'selected' : '' }}
                            value="{{ $genderKey }}"
                    >{{ $genderTitle }}</option>
                @endforeach
            </select>
            @error('gender')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        @can('canSetRole', auth()->user())
            <div class="mb-3">
                <select name="role"
                        class="custom-select form-control-border"
                        id="role"
                >
                    <option disabled selected>Роль</option>
                    @foreach(\App\Models\User::getRoles() as $role)
                        <option value="{{ $role }}">{{ $role }}</option>
                    @endforeach
                </select>
                @error('role')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>
        @endcan
        @can('canSetBalance', auth()->user())
            <div class="mb-3">
                <input type="number"
                       name="balance"
                       value="{{ old('balance') }}"
                       class="form-control"
                       placeholder="Баланс"
                       min="0"
                >
                @error('balance')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>
        @endcan
        <div class="mb-3">
            <input type="submit" class="btn btn-primary" value="Добавить">
        </div>
    </form>
@endsection
