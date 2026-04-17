@section('main_widgets')
    @php
        $widgets = [
            'order'          => ['title' => 'Заказы', 'classSuffix' => 'primary', 'access' => true],
            'product'        => ['title' => 'Продукты', 'classSuffix' => 'success', 'access' => true],
            'product_review' => ['title' => 'Отзывы', 'classSuffix' => 'warning', 'access' => true],
            'user'           => ['title' => 'Пользователи', 'classSuffix' => 'danger', 'access' => false],
        ];
    @endphp
    @can('viewAny', \App\Models\User::class)
        @php
            $widgets['user']['access'] = true;
        @endphp
    @endcan
    @php
        $links = [
            ['title' => 'Client', 'url' => '/', 'bg_color' => '#f69c63', 'text_color' => '#fff'],
            ['title' => 'Telescope', 'url' => '/admin/telescope', 'bg_color' => '#4040c8', 'text_color' => '#fff'],
            ['title' => 'Swagger', 'url' => '/api/documentation', 'bg_color' => '#85ea2d', 'text_color' => '#fff'],
            [
                'title'     => 'GitHub',
                'url'        => 'https://github.com/thealexander29/laravel-internetshop',
                'bg_color'   => '#1f2328',
                'text_color' => '#fff',
            ],
        ];
    @endphp
    @foreach ($widgets as $key => $widget)
        <div class="col-lg-3 col-6">
            <!--begin::Small Box Widget-->
            <div class="small-box text-bg-{{ $widget['classSuffix'] }}">
                <div class="inner">
                    <h3  data-{{ $key }}="{{ $countEntities[$key] }}">
                        {{ $countEntities[$key] }}
                    </h3>
                    <p>{{ $widget['title'] }}</p>
                </div>
                {!! file_get_contents(public_path("assets/images/main/{$key}.svg")) !!}
                @if ($widget['access'])
                    <a href="{{ route("{$key}.index") }}"
                       class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover"
                    >
                        Подробнее <i class="bi bi-link-45deg"></i>
                    </a>
                @else
                    <a href="{{ route('user.show', auth()->user()->id) }}"
                       class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover"
                    >
                        Профиль <i class="bi bi-link-45deg"></i>
                    </a>
                @endif
            </div>
            <!--end::Small Box Widget-->
        </div>
    @endforeach
    @foreach ($links as $link)
        <div class="col-lg-3 col-6">
            <!--begin::Small Box Widget-->
            <div class="small-box"
                 style="background-color: {{ $link['bg_color'] }}; color: {{ $link['text_color'] }};"
            >
                <div class="inner">
                    <h3  data-link="{{ $link['title'] }}">
                        {{ $link['title'] }}
                    </h3>
                </div>
                <a href="{{ $link['url'] }}"
                   target="_blank"
                   class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover"
                >
                    Перейти <i class="bi bi-link-45deg"></i>
                </a>
            </div>
            <!--end::Small Box Widget-->
        </div>
    @endforeach
@endsection
