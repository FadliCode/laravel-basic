<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/tabel', function () {
    return view('tabel');
})->name('tabel');

Route::get('/form', function () {
    return view('form');
})->name('form');

Route::resource('orders', OrderController::class);
