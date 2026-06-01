<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [HomeController::class, 'index']);

// Route /profile
Route::get('/profile', function () {
    return "Nama: Nurul Inayah <br>
            NIM: 12345678 <br>
            Program Studi: Teknologi Informasi";
});

// Route /welcome/{name}
Route::get('/welcome/{name}', function ($name) {
    return "Selamat datang, " . $name . "!";
});

// Route /dashboard ke controller
Route::get('/dashboard', [DashboardController::class, 'index']);