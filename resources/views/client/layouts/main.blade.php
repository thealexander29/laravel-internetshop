<!DOCTYPE html>
<html lang="ru">
    <head>
        <!-- Required Meta -->
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- Title For This Document -->
        <title>Магазинчик</title>
        <!-- Favicon For This Document -->
        <link rel="icon" type="image/jpg" href="{{ asset('assets/images/logo/logo-icon.jpg') }}">
        <link rel="shortcut icon" type="image/jpg" href="{{ asset('assets/images/logo/logo-icon.jpg') }}">
        <!-- Bootstrap 5 Css -->
        <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.5.1.1.min.css') }}">
        <!-- Google fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap"
              rel="stylesheet"
        >
        <!-- FlatIcon Css -->
        <link rel="stylesheet" href="{{ asset('assets/fonts/flaticon.css') }}">
        <!-- Slick Slider Css -->
        <link rel="stylesheet" href="{{ asset('assets/css/plugin/slick.css') }}">
        <!--  Ui Tabs Css -->
        <link rel="stylesheet" href="{{ asset('assets/css/plugin/jquery-ui.min.css') }}">
        <!-- Magnific-popup Css -->
        <link rel="stylesheet" href="{{ asset('assets/css/plugin/magnific-popup.css') }}">
        <!-- Nice Select Css -->
        <link rel="stylesheet" href="{{ asset('assets/css/plugin/nice-select.v1.0.css') }}">
        <!-- Animate Css -->
        <link rel="stylesheet" href="{{ asset('assets/css/plugin/animate.css') }}">
        <!-- Style Css -->
        <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
        <script src="{{ asset('assets/js/jqurey.v3.6.0.min.js') }}"></script>
        @vite('resources/js/app.js')
    </head>

    <body class="jewellery">
        <!-- ==========Preloader========== -->
        <div class="loader">
            <span>Загрузка...</span>
        </div>
        <!-- ==========Preloader========== -->
        <!--===scroll bottom to top===-->
        <a href="#" class="scrollToTop">
            <i class="flaticon-up-arrow"></i>
        </a>
        <!--===scroll bottom to top===-->

        @yield('content')

        <!--==== Js Scripts Start ====-->
        <script src="{{ asset('assets/js/popper.v2.9.3.min.js') }}"></script>
        <script src="{{ asset('assets/js/bootstrap.v5.1.1.min.js') }}"></script>
        <script src="{{ asset('assets/js/plugin/jquery-ui.min.js') }}"></script>
        <script src="{{ asset('assets/js/plugin/jarallax.min.js') }}"></script>
        <script src="{{ asset('assets/js/plugin/isotope.js') }}"></script>
        <script src="{{ asset('assets/js/plugin/slick.min.js') }}"></script>
        <script src="{{ asset('assets/js/plugin/jquery.magnific-popup.min.js') }}"></script>
        <script src="{{ asset('assets/js/plugin/tweenMax.min.js') }}"></script>
        <script src="{{ asset('assets/js/plugin/nice-select.v1.0.min.js') }}"></script>
        <script src="{{ asset('assets/js/plugin/wow.v1.3.0.min.js') }}"></script>
        <script src="{{ asset('assets/js/plugin/jquery.countdown.min.js') }}"></script>
        <script src="{{ asset('assets/js/main.js') }}"></script>
        <!--==== Js Scripts End ====-->
    </body>
</html>
