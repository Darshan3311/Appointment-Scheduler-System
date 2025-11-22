<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TimeslotController;
use App\Http\Controllers\AppointmentController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Authentication (No Auth Required)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// Public API - For Booking Flow
Route::get('/providers', [ProviderController::class, 'list']);
Route::get('/services', [ServiceController::class, 'list']);
Route::get('/providers/{id}/services', [ProviderController::class, 'getServices']);
Route::get('/timeslots', [TimeslotController::class, 'list']);

// User API (Authenticated)
Route::middleware(['auth.custom'])->group(function () {
    // Appointments
    Route::get('/appointments', [AppointmentController::class, 'list']);
    Route::post('/appointments', [AppointmentController::class, 'store']);
    Route::put('/appointments/{id}/cancel', [AppointmentController::class, 'cancel']);
});

// Admin API (Admin Only)
Route::middleware(['admin'])->group(function () {
    // Providers Management
    Route::post('/providers', [ProviderController::class, 'store']);
    Route::put('/providers/{id}', [ProviderController::class, 'update']);
    Route::delete('/providers/{id}', [ProviderController::class, 'destroy']);
    Route::post('/providers/{id}/services', [ProviderController::class, 'linkService']);
    Route::post('/providers/{id}/services/sync', [ProviderController::class, 'linkMultipleServices']);
    Route::delete('/providers/{providerId}/services/{serviceId}', [ProviderController::class, 'unlinkService']);
    
    // Services Management
    Route::post('/services', [ServiceController::class, 'store']);
    Route::put('/services/{id}', [ServiceController::class, 'update']);
    Route::delete('/services/{id}', [ServiceController::class, 'destroy']);
    
    // Time Slots Management
    Route::post('/timeslots', [TimeslotController::class, 'store']);
    Route::post('/timeslots/bulk', [TimeslotController::class, 'bulkCreate']);
    Route::put('/timeslots/{id}', [TimeslotController::class, 'update']);
    Route::delete('/timeslots/{id}', [TimeslotController::class, 'destroy']);
    
    // Appointments Management
    Route::put('/appointments/{id}', [AppointmentController::class, 'update']);
    Route::delete('/appointments/{id}', [AppointmentController::class, 'destroy']);
});
