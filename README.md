# Lab 10 - Laravel (Bài 1 - 8)

Website bán hàng E-Shopper thực hành Laravel 12: frontend, backend admin, đăng nhập/đăng xuất, Controller, Migration, Seeder, Validation.

## Cài đặt

```bash
composer install
cp .env.example .env
php artisan key:generate
# Tạo database "lab10" trong phpMyAdmin
php artisan migrate --seed
```

Mở trình duyệt: `http://localhost:8080/lab_10/` (đổi cổng theo Apache của XAMPP).

Tài khoản admin mẫu: `admin@gmail.com` / `123456`

## Nội dung các bài

| Bài | Nội dung | Đường dẫn | File chính |
|---|---|---|---|
| 1 | Cài Laravel, sửa trang welcome, chạy không cần `/public` | `/bai1` | `index.php`, `.htaccess`, `resources/views/welcome.blade.php` |
| 2 | Cắt giao diện E-Shopper vào layout | `/trang-chu` | `resources/views/layout.blade.php`, `public/frontend/` |
| 3 | Tách layout: `@include` top/slide/sidebar/footer, `@extends` + `@yield` cho trang con, HomeController | `/`, `/product`, `/news`, `/contact` | `resources/views/elements/`, `resources/views/pages/`, `HomeController.php` |
| 4 | Backend admin: trang đăng nhập, admin_layout, dashboard, đăng nhập/đăng xuất bằng bảng `tbl_admin` + Session | `/admin`, `/dashboard`, `/logout` | `AdminController.php`, `admin_login.blade.php`, `admin_layout.blade.php`, `admin/dashboard.blade.php` |
| 5 | Controller: truyền nhiều biến ra view | `/test` | `MyController.php`, `test.blade.php` |
| 6 | Migration: tạo bảng `news`, thêm cột, đổi tên cột, xóa cột | | `database/migrations/2026_12_19_*` |
| 7 | Seeder: tạo 10 tin mẫu bằng Faker | `/news` | `database/seeders/ItemsTableSeeder.php` |
| 8 | Validation form: rule, thông báo lỗi tiếng Việt, `$errors->first()` | `/admin/create` | `PostController.php`, `admin/create.blade.php` |

## Lệnh Artisan đã dùng

```bash
php artisan make:controller HomeController
php artisan make:controller AdminController
php artisan make:controller MyController
php artisan make:controller PostController --resource
php artisan make:migration create_tbl_admin_table --create=tbl_admin
php artisan make:migration create_news_table
php artisan make:migration edit_news_table
php artisan make:seed ItemsTableSeeder
php artisan migrate
php artisan db:seed --class=ItemsTableSeeder
```
