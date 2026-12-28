<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/car', function () {
    return view('car');
});

Route::get('/car-single', function () {
    return view('car-single');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/login-admin', function () {
    return view('login_admin');
});

Route::get('/register', function () {
    return view('register');
});

Route::get('/profile', function () {
    return view('profile');
});

Route::get('/payment', function () {
    return view('payment');
});

Route::get('/admin', function () {
    return view('admin');
});

Route::get('/update-mobil', function () {
    return view('update_mobil');
});