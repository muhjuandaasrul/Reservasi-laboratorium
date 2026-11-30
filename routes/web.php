<?php

use App\Http\Controllers\Api\EquipmentController;
use App\Http\Controllers\Api\LaboratoryController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\ScheduleController;
use App\Http\Controllers\Api\UsageLogController;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

/* ------------------------- WEB (session + CSRF) ------------------------- */
Route::get('/', fn () => redirect()->route('login'));
Route::view('/login', 'auth.login')->name('login')->middleware('guest');
Route::view('/register', 'auth.register')->name('register')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware(['guest', 'throttle:10,1']);
Route::post('/register', [AuthController::class, 'register'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::view('/dashboard', 'dashboard')->middleware('auth')->name('dashboard');

/* ------------------- REST API (session auth, JSON, RBAC) ------------------ */
Route::prefix('api')->middleware('json')->group(function () {
    // Publik
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1');

    // Harus login (admin & mahasiswa)
    Route::middleware('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);

        Route::apiResource('laboratories', LaboratoryController::class)->only(['index', 'show']);
        Route::apiResource('schedules', ScheduleController::class)->only(['index', 'show']);
        Route::get('equipment', [EquipmentController::class, 'index']);

        Route::get('reservations', [ReservationController::class, 'index']);
        Route::post('reservations', [ReservationController::class, 'store']);
        Route::get('reservations/{reservation}', [ReservationController::class, 'show']);
        Route::delete('reservations/{reservation}', [ReservationController::class, 'destroy']);

        Route::get('usage-logs', [UsageLogController::class, 'index']);
        Route::post('usage-logs', [UsageLogController::class, 'store']);
        Route::patch('usage-logs/{usageLog}/finish', [UsageLogController::class, 'finish']);

        // Khusus admin
        Route::middleware('role:admin')->group(function () {
            Route::apiResource('laboratories', LaboratoryController::class)->only(['store', 'update', 'destroy']);
            Route::apiResource('schedules', ScheduleController::class)->only(['store', 'update', 'destroy']);
            Route::patch('reservations/{reservation}/approve', [ReservationController::class, 'approve']);
            Route::patch('reservations/{reservation}/reject', [ReservationController::class, 'reject']);
        });
    });
});
