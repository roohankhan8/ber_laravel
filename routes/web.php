<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

// Landing Page (must be the root `/`)
Route::get('/', function () {
    return view('landing');   // resources/views/landing.blade.php
});

// Login Page
Route::get('/login', function () {
    return view('login'); // resources/views/login.blade.php
});

use App\Http\Middleware\EnsureAuthenticated;

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(EnsureAuthenticated::class);

Route::get('/member-dashboard', function () {
    return view('memeber_dashboard');
})->middleware(EnsureAuthenticated::class);

// Login and Logout Routes
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout']);