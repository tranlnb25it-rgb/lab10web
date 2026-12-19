<header id="header"><!--header-->
    <div class="header_top"><!--header_top-->
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <div class="contactinfo">
                        <a href="#"><i class="fa fa-phone"></i> +84 236 3667 117</a>
                        <a href="#"><i class="fa fa-envelope"></i> info@eshopper.vn</a>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="social-icons">
                        <a href="#"><i class="fa fa-facebook"></i></a>
                        <a href="#"><i class="fa fa-twitter"></i></a>
                        <a href="#"><i class="fa fa-google-plus"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div><!--/header_top-->

    <div class="header-middle"><!--header-middle-->
        <div class="container">
            <div class="row">
                <div class="col-sm-4">
                    <div class="logo"><a href="{{ URL::to('/trang-chu') }}">E<span>-</span>SHOPPER</a></div>
                </div>
                <div class="col-sm-8">
                    <div class="shop-menu">
                        <a href="#"><i class="fa fa-user"></i> Tài khoản</a>
                        <a href="#"><i class="fa fa-star"></i> Yêu thích</a>
                        <a href="#"><i class="fa fa-shopping-cart"></i> Giỏ hàng</a>
                        <a href="{{ URL::to('/admin') }}"><i class="fa fa-lock"></i> Quản trị</a>
                    </div>
                </div>
            </div>
        </div>
    </div><!--/header-middle-->

    <div class="header-bottom"><!--header-bottom-->
        <div class="container">
            <div class="row">
                <div class="col-sm-9">
                    <div class="mainmenu">
                        <ul>
                            <li><a href="{{ URL::to('/trang-chu') }}" class="{{ request()->is('/', 'trang-chu') ? 'active' : '' }}">Home</a></li>
                            <li><a href="{{ URL::to('/product') }}" class="{{ request()->is('product') ? 'active' : '' }}">Sản phẩm</a></li>
                            <li><a href="{{ URL::to('/news') }}" class="{{ request()->is('news') ? 'active' : '' }}">Tin tức</a></li>
                            <li><a href="{{ URL::to('/contact') }}" class="{{ request()->is('contact') ? 'active' : '' }}">Liên hệ</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="search_box"><input type="text" placeholder="Tìm kiếm"></div>
                </div>
            </div>
        </div>
    </div><!--/header-bottom-->
</header><!--/header-->
