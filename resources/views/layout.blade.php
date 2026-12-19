<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>@yield('title', 'Home') | E-Shopper</title>
    <link href="{{ asset('public/frontend/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('public/frontend/css/font-awesome.min.css') }}" rel="stylesheet">
    <link href="{{ asset('public/frontend/css/main.css') }}" rel="stylesheet">
</head><!--/head-->
<body>
<!--header-->
@include('elements.top')
<!--/header-->

<!--slider-->
@include('elements.slide')
<!--/slider-->

<section>
    <div class="container">
        <div class="row">
            <div class="col-sm-3">
                @include('elements.sidebar')
            </div>
            <div class="col-sm-9 padding-right">
                {{-- Dat cho cho cac trang con o day --}}
                @yield('content')
            </div>
        </div>
    </div>
</section>

<!--Footer-->
@include('elements.footer')
<!--/Footer-->

<script src="{{ asset('public/frontend/js/jquery.js') }}"></script>
<script src="{{ asset('public/frontend/js/bootstrap.min.js') }}"></script>
</body>
</html>
