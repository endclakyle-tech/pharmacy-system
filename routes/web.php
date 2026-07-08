<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\ReceivedPrescriptionController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserController;

// Auth routes (public)
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index']);

    Route::get('/medicines', [MedicineController::class, 'index']);
    Route::post('/medicines', [MedicineController::class, 'store']);
    Route::delete('/medicines/{medicine}', [MedicineController::class, 'destroy']);

    Route::get('/prescriptions', [ReceivedPrescriptionController::class, 'index']);
    Route::post('/prescriptions/{id}/dispense', [ReceivedPrescriptionController::class, 'dispense']);

    // Admin only: User Management
    Route::get('/users', [UserController::class, 'index']);
    Route::post('/users', [UserController::class, 'store']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);
});
