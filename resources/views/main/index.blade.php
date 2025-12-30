@extends('layouts.main')

@section('title')
    Главная
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('main') }}
@endsection

@section('content')
    @include('partials.main.widgets')
    @yield('main_widgets')
@endsection
