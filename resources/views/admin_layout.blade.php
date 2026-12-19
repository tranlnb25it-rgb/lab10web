<!DOCTYPE html>
<html lang="vi">
<head>
<title>@yield('title', 'Dashboard') | Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<!-- bootstrap-css -->
<link rel="stylesheet" href="{{ asset('public/backend/css/bootstrap.min.css') }}">
<!-- Custom CSS -->
<link href="{{ asset('public/backend/css/style.css') }}" rel="stylesheet" type="text/css" />
<!-- font-awesome icons -->
<link href="{{ asset('public/backend/css/font-awesome.min.css') }}" rel="stylesheet">
<script src="{{ asset('public/backend/js/jquery.js') }}"></script>
</head>
<body>
<section id="container">
<!--header start-->
<header class="header fixed-top clearfix">
    <!--logo start-->
    <div class="brand">
        <a href="{{ URL::to('/dashboard') }}">ADMIN</a>
    </div>
    <!--logo end-->
    <div class="top-nav clearfix">
        <!-- user login dropdown start-->
        <ul class="nav pull-right top-menu" style="list-style:none;margin:0">
            <li class="dropdown">
                <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                    <i class="fa fa-user-circle fa-lg"></i>
                    <span class="username">
                        <?php
                        // Bai tap 3 - Buoc 13: hien thi ten nguoi dung
                        $name = Session::get('admin_name');
                        if ($name) {
                            echo $name;
                        }
                        ?>
                    </span>
                    <b class="caret"></b>
                </a>
                <ul class="dropdown-menu dropdown-menu-right">
                    <li><a href="#"><i class="fa fa-suitcase"></i> Hồ sơ</a></li>
                    <li><a href="#"><i class="fa fa-cog"></i> Cài đặt</a></li>
                    <li><a href="{{ URL::to('/logout') }}"><i class="fa fa-key"></i> Đăng xuất</a></li>
                </ul>
            </li>
        </ul>
        <!-- user login dropdown end -->
    </div>
</header>
<!--header end-->

<!--sidebar start-->
<aside>
    <div id="sidebar">
        <!-- sidebar menu start-->
        <ul class="sidebar-menu">
            <li><a class="{{ request()->is('dashboard') ? 'active' : '' }}" href="{{ URL::to('/dashboard') }}"><i class="fa fa-dashboard"></i> Tổng quan</a></li>
            <li><a class="{{ request()->is('admin/create') ? 'active' : '' }}" href="{{ URL::to('/admin/create') }}"><i class="fa fa-book"></i> Thêm bài viết (Bài 8)</a></li>
            <li><a href="{{ URL::to('/news') }}" target="_blank"><i class="fa fa-newspaper-o"></i> Xem tin tức</a></li>
            <li><a href="{{ URL::to('/trang-chu') }}" target="_blank"><i class="fa fa-home"></i> Xem website</a></li>
            <li><a href="{{ URL::to('/logout') }}"><i class="fa fa-sign-out"></i> Đăng xuất</a></li>
        </ul>
        <!-- sidebar menu end-->
    </div>
</aside>
<!--sidebar end-->

<!--main content start-->
<section id="main-content">
    <section class="wrapper">
        @yield('admin_content')
    </section>
    <!-- footer -->
    <div class="footer">
        <div class="wthree-copyright">
            <p>Bản quyền thuộc về Lab 10 - Laravel | Template: <a href="http://w3layouts.com">W3layouts</a></p>
        </div>
    </div>
    <!-- / footer -->
</section>
<!--main content end-->
</section>
<script src="{{ asset('public/backend/js/bootstrap.min.js') }}"></script>
</body>
</html>
