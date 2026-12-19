<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MyController;
use App\Http\Controllers\PostController;

/* ===== Bai 1: trang welcome (Lap trinh Web laravel sdc) ===== */
Route::get('/bai1', function () {
    return view('welcome');
});

/* ===== Bai 2 - 3: Frontend (layout + trang con) ===== */
Route::get('/', [HomeController::class, 'index']);
Route::get('/trang-chu', [HomeController::class, 'index']);
Route::get('/product', [HomeController::class, 'product']);
Route::get('/news', [HomeController::class, 'news']);
Route::get('/contact', [HomeController::class, 'contact']);

/* ===== Bai 4: Backend - dang nhap / dang xuat ===== */
Route::get('/admin', [AdminController::class, 'index']);
Route::get('/dashboard', [AdminController::class, 'show_dashboard']);
Route::post('/admin-dashboard', [AdminController::class, 'dashboard']);
Route::get('/logout', [AdminController::class, 'logout']);

/* ===== Bai 5: Controller ===== */
Route::get('/test', [MyController::class, 'index']);

/* ===== Bai 8: Validation form ===== */
Route::get('/admin/create', [PostController::class, 'create']);
Route::post('/admin/create', [PostController::class, 'store']);
