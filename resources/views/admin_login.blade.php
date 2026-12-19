<!DOCTYPE html>
<html lang="vi">
<head>
<title>Đăng nhập quản trị | Admin</title>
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
<div class="log-w3">
<div class="w3layouts-main">
    <h2>Đăng nhập quản trị</h2>
    <?php
    // Bai tap 3 - Buoc 11: hien thi thong bao loi
    $message = Session::get('message');
    if ($message) {
        echo '<span class="text-alert">' . $message . '</span>';
        Session::put('message', null);
    }
    ?>
    <form action="{{ URL::to('/admin-dashboard') }}" method="post">
        {{ csrf_field() }}
        <input type="text" class="ggg" name="admin_email" placeholder="Nhập E-MAIL" required="">
        <input type="password" class="ggg" name="admin_password" placeholder="Nhập PASSWORD" required="">
        <span><input type="checkbox" /> Nhớ đăng nhập</span>
        <h6><a href="#">Quên mật khẩu?</a></h6>
        <div class="clearfix"></div>
        <input type="submit" value="Đăng nhập" name="login">
    </form>
    <p class="hint">Tài khoản mẫu: admin@gmail.com / 123456</p>
    <p><a href="{{ URL::to('/trang-chu') }}">&larr; Về trang chủ</a></p>
</div>
</div>
<script src="{{ asset('public/backend/js/bootstrap.min.js') }}"></script>
</body>
</html>
