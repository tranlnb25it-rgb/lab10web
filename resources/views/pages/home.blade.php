@extends('layout')
@section('title', 'Trang chủ')
@section('content')
<div class="features_items"><!--features_items-->
    <h2 class="title"><b>Sản phẩm nổi bật</b></h2>
    {{-- Chi giu lai 1 khung san pham va dung vong lap de hien thi 3 san pham tren 1 hang --}}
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
</div><!--/features_items-->
<div class="clearfix"></div>
<div class="recommended_items"><!--recommended_items-->
    <h2 class="title"><b>Gợi ý cho bạn</b></h2>
    @foreach (array_slice($products, 0, 3) as $product)
    <div class="col-sm-4">
        <div class="product-image-wrapper">
            <div class="product-icon"><i class="fa {{ $product['icon'] }}"></i></div>
            <h2>{{ number_format($product['price'] * 0.9) }}đ</h2>
            <p>{{ $product['name'] }} <span class="label label-warning">-10%</span></p>
            <a href="#" class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i> Thêm vào giỏ</a>
        </div>
    </div>
    @endforeach
</div><!--/recommended_items-->
@endsection
