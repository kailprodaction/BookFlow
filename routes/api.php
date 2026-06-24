<?php

use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\SpecialistController;
use Illuminate\Support\Facades\Route;

// ---- Public ---------------------------------------------------------------
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/services', [ServiceController::class, 'index']);
Route::get('/services/{service}', [ServiceController::class, 'show']);

Route::get('/specialists', [SpecialistController::class, 'index']);
Route::get('/specialists/{specialist}', [SpecialistController::class, 'show']);
Route::get('/specialists/{specialist}/availability', [SpecialistController::class, 'availability']);

// ---- Authenticated (Sanctum token) ---------------------------------------
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/appointments', [AppointmentController::class, 'index']);
    Route::post('/appointments', [AppointmentController::class, 'store']);
    Route::get('/appointments/{appointment}', [AppointmentController::class, 'show']);
    Route::patch('/appointments/{appointment}/reschedule', [AppointmentController::class, 'reschedule']);
    Route::delete('/appointments/{appointment}', [AppointmentController::class, 'cancel']);
});
