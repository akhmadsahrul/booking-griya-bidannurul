<?php

use Illuminate\Support\Facades\Route;

// HOME INDEX
Route::get('/', function () {
    return view('/index');
})->name('home');
Route::get('/layanan', function () {
    return view('layanan');
})->name('layanan');
Route::get('/about', function () {
    return view('about');
})->name('about');


// ADMIN
Route::get('/dashboard', function () {
    return view('/admin/dashboard');
});
