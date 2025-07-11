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
        <div class="mb-3">
            <input type="text"
                   name="name"
                   value="{{ $user->name ?? old('name') }}"
                   class="form-control"
                   placeholder="Имя"
            >
            @error('name')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <input type="text"
                   name="surname"
                   value="{{ $user->surname ?? old('surname') }}"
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
                   value="{{ $user->patronymic ?? old('patronymic') }}"
                   class="form-control"
                   placeholder="Отчество"
            >
            @error('patronymic')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <input type="text"
                   name="age"
                   value="{{ $user->age ?? old('age') }}"
                   class="form-control"
                   placeholder="Возраст"
            >
            @error('age')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-3">
            <input type="text"
                   name="address"
                   value="{{ $user->address ?? old('address') }}"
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
        <div class="mb-3">
            <input type="submit" class="btn btn-primary" value="Редактировать">
        </div>
    </form>
@endsection
