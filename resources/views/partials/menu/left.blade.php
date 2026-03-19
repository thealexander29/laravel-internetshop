@section('menu_left')
    @php
        $menus = [
            ['route' => 'order.index', 'title' => 'Заказы'],
            ['route' => 'shipping.index', 'title' => 'Доставки'],
            ['route' => 'payment.index', 'title' => 'Оплаты'],
            ['route' => 'product.index', 'title' => 'Продукты'],
            ['route' => 'product_review.index', 'title' => 'Отзывы на продукты'],
            ['route' => 'group.index', 'title' => 'Группы'],
            ['route' => 'category.index', 'title' => 'Категории'],
            ['route' => 'tag.index', 'title' => 'Теги'],
            ['route' => 'color.index', 'title' => 'Цвета'],
            ['route' => 'banner.index', 'title' => 'Баннеры'],
            ['route' => 'menu.index', 'title' => 'Меню'],
            ['route' => 'page.index', 'title' => 'Страницы сайта'],
            ['route' => 'subscription.index', 'title' => 'Подписки'],
            ['route' => 'subscription_type.index', 'title' => 'Типы подписок'],
            ['route' => 'mail.index', 'title' => 'Рассылки'],
        ];
    @endphp
    @can('viewAny', \App\Models\User::class)
        @php
            $menus = array_merge($menus, [
                ['route' => 'user.index', 'title' => 'Пользователи'],
            ]);
        @endphp
    @endcan
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <!--begin::Sidebar Menu-->
            <ul
                class="nav sidebar-menu flex-column"
                data-lte-toggle="treeview"
                role="menu"
                data-accordion="false"
            >
                @foreach($menus as $menu)
                    <li class="nav-item">
                        <a href="{{ route($menu['route']) }}" class="nav-link" data-route="{{ $menu['route'] }}">
                            <p>{{ $menu['title'] }}</p>
                        </a>
                    </li>
                @endforeach
            </ul>
            <!--end::Sidebar Menu-->
        </nav>
    </div>
@endsection
