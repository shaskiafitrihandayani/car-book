<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('index'));
Route::get('/car', fn() => view('car'));
Route::get('/car-single', fn() => view('car-single'));
Route::get('/login', fn() => view('login'));
Route::get('/login-admin', fn() => view('login_admin'));
Route::get('/register', fn() => view('register'));
Route::get('/payment', fn() => view('payment'));
Route::get('/profile', fn() => view('profile'));
Route::get('/admin', fn() => view('admin'));
Route::get('/update-mobil', fn() => view('update_mobil'));