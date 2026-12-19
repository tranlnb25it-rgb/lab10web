<section id="slider"><!--slider-->
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div id="slider-carousel" class="carousel slide" data-ride="carousel">
                    <ol class="carousel-indicators">
                        <li data-target="#slider-carousel" data-slide-to="0" class="active"></li>
                        <li data-target="#slider-carousel" data-slide-to="1"></li>
                        <li data-target="#slider-carousel" data-slide-to="2"></li>
                    </ol>
                    <div class="carousel-inner">
                        @php
                            $slides = [
                                ['Thời trang nữ', 'fa-female', 'Bộ sưu tập mùa đông 2026'],
                                ['Thời trang nam', 'fa-male', 'Phong cách lịch lãm mỗi ngày'],
                                ['Phụ kiện', 'fa-shopping-bag', 'Giảm giá đến 50%'],
                            ];
                        @endphp
                        @foreach ($slides as $i => $s)
                        <div class="item {{ $i == 0 ? 'active' : '' }}">
                            <div class="col-sm-6">
                                <h1><span>E</span>-SHOPPER</h1>
                                <h2>{{ $s[0] }}</h2>
                                <p>{{ $s[2] }}</p>
                                <a href="{{ URL::to('/product') }}" class="btn btn-get">Mua ngay</a>
                            </div>
                            <div class="col-sm-6 big-icon"><i class="fa {{ $s[1] }}"></i></div>
                        </div>
                        @endforeach
                    </div>
                    <a href="#slider-carousel" class="left carousel-control" data-slide="prev"><i class="fa fa-angle-left" style="margin-top:130px;font-size:40px;color:#FE980F"></i></a>
                    <a href="#slider-carousel" class="right carousel-control" data-slide="next"><i class="fa fa-angle-right" style="margin-top:130px;font-size:40px;color:#FE980F"></i></a>
                </div>
            </div>
        </div>
    </div>
</section><!--/slider-->
