@unless ($breadcrumbs->isEmpty())
    <ol class="breadcrumb float-sm-end">
        @foreach ($breadcrumbs as $breadcrumb)
            @if ($breadcrumb->url !== null && empty($loop->last))
                <li class="breadcrumb-item"><a href="{{ $breadcrumb->url }}">{{ $breadcrumb->title }}</a></li>
            @else
                <li class="breadcrumb-item active">{{ $breadcrumb->title }}</li>
            @endif
        @endforeach
    </ol>
@endunless
