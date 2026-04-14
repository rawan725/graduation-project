<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;

// الصفحة الرئيسية
Route::get('/', function () {
    return view('welcome');
});

// صفحة التسجيل
Route::get('/register', [RegisterController::class, 'showForm'])->name('register.form');
Route::post('/register', [RegisterController::class, 'register'])->name('register');

// صفحة تسجيل الدخول
Route::get('/login', function () {
    return view('login');
})->name('login');

// استقبال بيانات تسجيل الدخول
Route::post('/login', [LoginController::class, 'login'])->name('login.post');

// صفحة الداشبورد بعد تسجيل الدخول
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');

Route::get('/', function () {
    return view('pages.home');
});

Route::get('/about', function () {
    return view('pages.about');
});

Route::get('/services', function () {
    return view('pages.services');
});

Route::get('/contact', function () {
    return view('pages.contact');
});

Route::get('/blog', function () {
    return view('pages.blog');
});
