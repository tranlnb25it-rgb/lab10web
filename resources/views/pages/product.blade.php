@extends('layout')
@section('title', 'Sản phẩm')
@section('content')
<h2 class="title"><b>Tất cả sản phẩm</b></h2>
<p>Đây là trang sản phẩm</p>
@foreach ($products as $product)
<div class="col-sm-4">
    <div class="product-image-wrapper">
        <div class="product-icon"><i class="fa {{ $product['icon'] }}"></i></div>
        <h2>{{ number_format($product['price']) }}đ</h2>
        <p>{{ $product['name'] }}</p>
        <a href="#" class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i> Thêm vào giỏ</a>
    </div>
</div>
@endforeach
@endsection
