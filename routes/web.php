<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarberController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BookingController;

// Authentication routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes (require authentication)
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Barber routes
    Route::resource('barbers', BarberController::class);
    
    // User routes (customers)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    
    // Booking routes
    Route::resource('bookings', BookingController::class);
});

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});
