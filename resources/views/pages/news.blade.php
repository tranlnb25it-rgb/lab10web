@extends('layout')
@section('title', 'Tin tức')
@section('content')
<h2 class="title"><b>Tin tức</b></h2>
<p>Đây là trang tin tức. Dữ liệu lấy từ bảng <code>news</code> (tạo bằng Migration - Bài 6, dữ liệu mẫu từ Seeder - Bài 7).</p>
@forelse ($news as $item)
<div class="news-item">
    <h3>{{ $item->title }}</h3>
    <small><i class="fa fa-envelope"></i> {{ $item->email }} &nbsp; <i class="fa fa-clock-o"></i> {{ $item->created_at }}</small>
    <p>{{ $item->description }}</p>
</div>
@empty
<div class="alert alert-info">Chưa có tin tức. Chạy <code>php artisan db:seed --class=ItemsTableSeeder</code> để tạo dữ liệu mẫu.</div>
@endforelse
@endsection
