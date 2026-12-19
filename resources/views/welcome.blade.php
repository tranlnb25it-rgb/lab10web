<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lab 10 - Bai 1</title>
    <link href="{{ asset('public/frontend/css/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body>
<div class="container" style="padding-top:60px; text-align:center">
    {{-- Bai 1: sua noi dung "Laravel" thanh "Lap trinh Web laravel sdc" --}}
    <h1>Lap trinh Web laravel sdc</h1>
    <p>Laravel {{ app()->version() }} dang chay tai <code>{{ url('/') }}</code> (khong can /public)</p>
    <p><a class="btn btn-warning" href="{{ URL::to('/trang-chu') }}">Vao trang chu (Bai 2 - 3)</a></p>
</div>
</body>
</html>
