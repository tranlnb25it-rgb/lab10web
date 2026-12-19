<footer id="footer"><!--Footer-->
    <div class="footer-top">
        <div class="container">
            <div class="row">
                <div class="col-sm-4">
                    <h2>E-SHOPPER</h2>
                    <p>Website bán hàng thực hành Laravel - Lab 10</p>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-widget">
        <div class="container">
            <div class="row">
                <div class="col-sm-3"><div class="single-widget"><h2>Dịch vụ</h2>
                    <ul><li><a href="#">Hỗ trợ trực tuyến</a></li><li><a href="{{ URL::to('/contact') }}">Liên hệ</a></li><li><a href="#">Trạng thái đơn hàng</a></li></ul></div></div>
                <div class="col-sm-3"><div class="single-widget"><h2>Mua sắm</h2>
                    <ul><li><a href="{{ URL::to('/product') }}">Sản phẩm</a></li><li><a href="#">Thời trang nam</a></li><li><a href="#">Thời trang nữ</a></li></ul></div></div>
                <div class="col-sm-3"><div class="single-widget"><h2>Chính sách</h2>
                    <ul><li><a href="#">Điều khoản sử dụng</a></li><li><a href="#">Bảo mật</a></li><li><a href="#">Đổi trả</a></li></ul></div></div>
                <div class="col-sm-3"><div class="single-widget"><h2>Về chúng tôi</h2>
                    <ul><li><a href="{{ URL::to('/news') }}">Tin tức</a></li><li><a href="#">Tuyển dụng</a></li><li><a href="#">Cửa hàng</a></li></ul></div></div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <p class="pull-left">Copyright © {{ date('Y') }} E-SHOPPER. All rights reserved.</p>
            <p class="pull-right">Lab 10 - Laravel</p>
            <div class="clearfix"></div>
        </div>
    </div>
</footer><!--/Footer-->
