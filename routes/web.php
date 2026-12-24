<?php

use App\Http\Controllers\AccountController as Account;
use App\Http\Controllers\AdminController as Admin;
use App\Http\Controllers\MarketController as Market;
use App\Http\Controllers\OrderController as Order;
use Illuminate\Support\Facades\Route;

Route::get('/', [Market::class, 'home'])->name('home');
Route::get('/cari', [Market::class, 'search']);
Route::get('/pekerja/{id}', [Market::class, 'show'])->whereNumber('id');
Route::get('/foto/{file}', [Account::class, 'photo'])->where('file', '[a-zA-Z0-9]+\.(jpg|jpeg|png)');
Route::middleware('guest')->group(function () {
    Route::view('/masuk', 'auth', ['register' => false])->name('login');
    Route::view('/daftar', 'auth', ['register' => true]);
    Route::post('/daftar', [Account::class, 'register'])->middleware('throttle:10,1');
    Route::post('/masuk', [Account::class, 'login'])->middleware('throttle:8,1');
});
Route::middleware('auth')->group(function () {
    Route::post('/keluar', [Account::class, 'logout']);
    Route::get('/dashboard', [Account::class, 'dashboard'])->name('dashboard');
    Route::view('/akun', 'account');
    Route::put('/akun', [Account::class, 'update']);
    Route::put('/sandi', [Account::class, 'password']);
    Route::get('/pesanan', [Order::class, 'index']);
    Route::get('/pesanan/{id}', [Order::class, 'show']);
    Route::patch('/pesanan/{id}', [Order::class, 'change'])->middleware('role:customer,worker');
    Route::middleware('role:customer')->group(function () {
        Route::get('/pesan/{id}', [Order::class, 'create']);
        Route::post('/pesan/{id}', [Order::class, 'store']);
        Route::get('/pesanan/{id}/ulasan', [Order::class, 'form']);
        Route::post('/pesanan/{id}/ulasan', [Order::class, 'review']);
        Route::put('/pesanan/{id}/ulasan', [Order::class, 'review']);
        Route::delete('/pesanan/{id}/ulasan', [Order::class, 'remove']);
    });
    Route::middleware('role:worker')->group(function () {
        Route::get('/profil', [Account::class, 'profile']);
        Route::put('/profil', [Account::class, 'save']);
        Route::delete('/profil', [Account::class, 'remove']);
    });
    Route::get('/ulasan', [Admin::class, 'reviews'])->middleware('role:admin,worker');
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/', [Account::class, 'dashboard']);
        Route::get('/pengguna', [Admin::class, 'users']);
        Route::patch('/pengguna/{user}', [Admin::class, 'toggle']);
        Route::get('/kategori', [Admin::class, 'catalog']);
        Route::post('/kategori/{kind}/{id?}', [Admin::class, 'save'])->whereIn('kind', ['kategori', 'keahlian']);
        Route::patch('/ulasan/{review}',[Admin::class, 'moderate']);
    });
});
