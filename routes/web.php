<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
});
Route::get('/produk', function () {
    return view('produk');
});
Route::get('/detail', function () {
    return view('detail');
});
Route::get('/login', function () {
    return view('login');
});
Route::get('/tentang', function () {
    return view('tentang');
});
Route::get('/register', function () {
    return view('register');
});
Route::get('/dashboard', function () {
    return view('dashboard');
});
Route::get('/cart', function () {
    return view('cart');
});
Route::get('/checkout', function () {
    return view('checkout');
});
Route::get('/orders', function () {
    return view('orders');
});
Route::get('/admin', function () {
    return view('admin');
});
Route::get('/tambah-produk', function () {
    return view('tambah_produk');
});
Route::get('/edit-produk', function () {
    return view('edit_produk');
});