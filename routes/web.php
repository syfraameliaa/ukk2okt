<?php

use App\Http\Controllers\EkstraController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/index', function () {
    return view('index');
});

Route::get('/galeri', [GaleriController::class,'galeri']);
Route::get('/ekstra', [EkstraController::class,'ekstra']);
Route::get('/profil', [ProfilController::class,'profil']);
