<div class="left-sidebar">
    <h2 class="title"><b>Danh mục</b></h2>
    <div class="panel-group category-products"><!--category-products-->
        @foreach (['Thể thao', 'Nam', 'Nữ', 'Trẻ em', 'Thời trang', 'Nội thất', 'Túi xách', 'Giày dép'] as $cat)
        <div class="panel panel-default">
            <div class="panel-heading" style="background:none;border:0;padding:0">
                <h4 class="panel-title"><a href="#">{{ $cat }}</a></h4>
            </div>
        </div>
        @endforeach
    </div><!--/category-products-->

    <div class="brands_products" style="margin-top:30px"><!--brands_products-->
        <h2 class="title"><b>Thương hiệu</b></h2>
        <div class="brands-name">
            <ul>
                @foreach (['Acne' => 50, 'Grüne Erde' => 56, 'Albiro' => 27, 'Ronhill' => 32, 'Oddmolly' => 5] as $brand => $count)
                <li><a href="#">{{ $brand }} <span>({{ $count }})</span></a></li>
                @endforeach
            </ul>
        </div>
    </div><!--/brands_products-->
</div>
