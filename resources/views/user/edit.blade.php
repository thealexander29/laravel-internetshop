@extends('layouts.main')

@section('title')
    Редактировать пользователя
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('edit_user', $user) }}
@endsection

@section('content')
    <form action="{{ route('user.update', $user->id) }}" method="post">
        @csrf
        @method('patch')
        <input type="hidden" name="user_id" value="{{ $user->id }}">
        <div class="mb-3">
            <input type="text"
                   name="name"
                   value="{{  old('name') ?? $user->name }}"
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
                   value="{{ old('email') ?? $user->email }}"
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
                   placeholder="Новый пароль"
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
                   value="{{ old('surname') ?? $user->surname }}"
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
                   value="{{ old('patronymic') ?? $user->patronymic }}"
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
                   value="{{ $user->age ?? old('age') }}"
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
                   value="{{ old('address') ?? $user->address }}"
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
                    <option {{ $user->gender === $genderKey || (int)old('gender') === $genderKey ? 'selected' : '' }}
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
                        <option {{ $user->role === $role ? 'selected' : '' }} value="{{ $role }}">{{ $role }}</option>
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
                       value="{{ $user->balance ?? old('balance') }}"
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
            <input type="submit" class="btn btn-primary" value="Редактировать">
        </div>
    </form>
@endsection
