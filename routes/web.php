<?php

use App\Http\Controllers\EkstraController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/ekstra', [EkstraController::class,'ekstra']);
Route::get('/profil', [ProfilController::class,'profil']);
