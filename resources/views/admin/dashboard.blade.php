@extends('admin_layout')
@section('title', 'Dashboard')
@section('admin_content')
<h3>Chào mừng bạn đến với trang quản trị, {{ Session::get('admin_name') }}!</h3>
<div class="row" style="margin-top:20px">
    <div class="col-sm-4"><div class="stat-box"><h3>{{ $totalNews }}</h3>Tin tức (bảng news)</div></div>
    <div class="col-sm-4"><div class="stat-box"><h3>{{ $totalAdmins }}</h3>Quản trị viên (bảng tbl_admin)</div></div>
    <div class="col-sm-4"><div class="stat-box"><h3>6</h3>Sản phẩm mẫu</div></div>
</div>
@endsection
