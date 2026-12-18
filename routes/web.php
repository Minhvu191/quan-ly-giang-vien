<?php
 
use App\Http\Controllers\GiangVienController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;
 
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/gioi-thieu', [PageController::class, 'about'])->name('about');
 
// 7 route CRUD cho giảng viên, URL dạng /giang-vien, /giang-vien/{giangvien}, ...
// parameters(): đổi tên tham số thành {giangvien}; names(): đặt tên route giangvien.index, giangvien.create, ...
Route::resource('giang-vien', GiangVienController::class)
    ->parameters(['giang-vien' => 'giangvien'])
    ->names('giangvien');
