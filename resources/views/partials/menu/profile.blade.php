@section('menu_profile')
    <ul class="navbar-nav ms-auto">
        <!--begin::User Menu Dropdown-->
        @if (Route::has('login'))
            @auth
                <li class="nav-item dropdown user-menu">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                        <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                    </a>
                    <form action="{{ route('logout') }}" method="post">
                        @csrf
                        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                            <!--begin::Menu Body-->
                            <li>
                                <!--begin::Row-->
                                <div class="row">
                                    @can('view', auth()->user())
                                        <a href="{{ route('user.show', auth()->user()->id) }}"
                                           class="btn btn-default btn-flat"
                                        >Профиль</a>
                                    @endcan
                                    <input type="submit" class="btn btn-default btn-flat float-end" value="Выйти">
                                </div>
                                <!--end::Row-->
                            </li>
                            <!--end::Menu Body-->
                        </ul>
                    </form>
                </li>
            @else
                <li class="nav-item dropdown user-menu">
                    <a href="{{ route('login') }}" class="nav-link">
                        <span class="d-none d-md-inline">Авторизация</span>
                    </a>
                </li>
                <li class="nav-item dropdown user-menu">
                    <a href="{{ route('register') }}" class="nav-link">
                        <span class="d-none d-md-inline">Регистрация</span>
                    </a>
                </li>
            @endauth
        @endif
        <!--end::User Menu Dropdown-->
    </ul>
@endsection
