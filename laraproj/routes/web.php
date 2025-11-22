<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TimeslotController;
use App\Http\Controllers\AppointmentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Routes
Route::get('/', [HomeController::class, 'index']);
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

// User Routes (Authenticated)
Route::middleware(['auth.custom'])->group(function () {
    Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/book-appointment', [UserController::class, 'showBookingPage'])->name('book.appointment');
    Route::get('/confirmation', [UserController::class, 'showConfirmation'])->name('confirmation');
});

// Admin Routes (Admin Only)
Route::middleware(['admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Providers
    Route::get('/providers', [ProviderController::class, 'index'])->name('admin.providers');
    
    // Services
    Route::get('/services', [ServiceController::class, 'index'])->name('admin.services');
    
    // Time Slots
    Route::get('/timeslots', [TimeslotController::class, 'index'])->name('admin.timeslots');
    
    // Appointments
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('admin.appointments');
});
