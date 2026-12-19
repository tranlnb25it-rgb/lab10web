<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    // Danh sach san pham mau (chua co bang san pham)
    private function products()
    {
        return [
            ['name' => 'Áo thun nam',       'price' => 150000, 'icon' => 'fa-male'],
            ['name' => 'Váy công sở',       'price' => 320000, 'icon' => 'fa-female'],
            ['name' => 'Túi xách da',       'price' => 450000, 'icon' => 'fa-shopping-bag'],
            ['name' => 'Đồng hồ thời trang','price' => 990000, 'icon' => 'fa-clock-o'],
            ['name' => 'Kính mát',          'price' => 210000, 'icon' => 'fa-eye'],
            ['name' => 'Mũ lưỡi trai',      'price' => 90000,  'icon' => 'fa-graduation-cap'],
        ];
    }

    // Bai 3 - 4: trang chu
    public function index()
    {
        return view('pages.home')->with('products', $this->products());
    }

    public function product()
    {
        return view('pages.product')->with('products', $this->products());
    }

    // Lay tin tuc tu bang news (Bai 6 - 7)
    public function news()
    {
        $news = DB::table('news')->orderByDesc('id')->get();
        return view('pages.news')->with('news', $news);
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
