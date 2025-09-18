<?php

use App\Http\Controllers\EkstraController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/index', function () {
    return view('index');
});

Route::get('/profil', function () {
    return view('profil');
});

Route::get('/galeri', function () {
    return view('galeri');
});

Route::get('/ekstra', [EkstraController::class,'index']);

Route::get('/berita', function () {
    return view('berita');
});