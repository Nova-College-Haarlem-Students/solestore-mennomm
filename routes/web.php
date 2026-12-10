<?php

use App\Http\Controllers\SneakerController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BrandController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/over', function () {
    return view('over');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::resource('/brands', BrandController::class);
Route::resource('/sneakers', SneakerController::class);