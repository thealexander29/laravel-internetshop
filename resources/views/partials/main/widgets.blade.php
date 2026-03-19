@section('main_widgets')
    @php
        $widgets = [
            ['entityName' => 'order', 'title' => 'Заказы', 'classSuffix' => 'primary'],
            ['entityName' => 'product', 'title' => 'Продукты', 'classSuffix' => 'success'],
            ['entityName' => 'product_review', 'title' => 'Отзывы', 'classSuffix' => 'warning'],
        ];
    @endphp
    @can('viewAny', \App\Models\User::class)
        @php
            $widgets = array_merge($widgets, [
                ['entityName' => 'user', 'title' => 'Пользователи', 'classSuffix' => 'danger'],
            ]);
        @endphp
    @endcan
    @foreach($widgets as $widget)
        <div class="col-lg-3 col-6">
            <!--begin::Small Box Widget-->
            <div class="small-box text-bg-{{ $widget['classSuffix'] }}">
                <div class="inner">
                    <h3  data-{{ $widget['entityName'] }}="{{ $countEntities[$widget['entityName']] }}">
                        {{ $countEntities[$widget['entityName']] }}
                    </h3>
                    <p>{{ $widget['title'] }}</p>
                </div>
                {!! file_get_contents(public_path("assets/images/main/{$widget['entityName']}.svg")) !!}
                <a href="{{ route("{$widget['entityName']}.index") }}"
                   class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover"
                >
                    Подробнее <i class="bi bi-link-45deg"></i>
                </a>
            </div>
            <!--end::Small Box Widget-->
        </div>
    @endforeach
@endsection
