<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Default route -> if logged in go to blogs, else login

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('blogs.index')
        : redirect()->route('login');
});

// ========================
// Authentication Routes
// ========================

// Login
Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthenticatedSessionController::class, 'store']);

// Register
Route::get('/register', [RegisteredUserController::class, 'create'])
    ->middleware('guest')
    ->name('register');

Route::post('/register', [RegisteredUserController::class, 'store']);

// Logout
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// ========================
// Blog Routes (protected)
// ========================
Route::middleware('auth')->group(function () {
    Route::resource('blogs', BlogController::class);
});
