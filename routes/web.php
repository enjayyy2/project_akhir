<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/dashboard', function () {
    return view('Admin/dashboard');
});
Route::get('/berita', function () {
    return view('Admin/berita');
});
Route::get('/pengguna', function () {
    return view('Admin/pengguna');
});
Route::get('/komentar', function () {
    return view('Admin/komentar');
});
Route::get('/home', function () {
    return view('User/home');
});
Route::get('/beritaterbaru', function () {
    return view('User/beritaterbaru');
});
Route::get('/login', function () {
    return view('User/login');
});
Route::get('/register', function () {
    return view('User/register');
});