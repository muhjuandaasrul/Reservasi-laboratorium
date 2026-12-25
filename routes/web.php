<?php

use App\Http\Controllers\Api\EquipmentController;
use App\Http\Controllers\Api\LaboratoryController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\ScheduleController;
use App\Http\Controllers\Api\UsageLogController;
use App\Http\Controllers\Api\TokenController;
use Illuminate\Support\Facades\Route;

/* Antarmuka (memanggil REST API dengan Bearer token) */
Route::view('/', 'app');

/* ------------------- REST API (Bearer token, JSON, RBAC) ------------------ */
Route::prefix('api')->middleware('json')->group(function () {
    // Publik
    Route::post('register', [TokenController::class, 'register']);
    Route::post('login', [TokenController::class, 'login'])->middleware('throttle:10,1');

    // Harus login (admin & mahasiswa)
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [TokenController::class, 'logout']);
        Route::get('me', [TokenController::class, 'me']);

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
            Route::apiResource('equipment', EquipmentController::class)->only(['store', 'update', 'destroy']);
            Route::apiResource('schedules', ScheduleController::class)->only(['store', 'update', 'destroy']);
            Route::patch('reservations/{reservation}/approve', [ReservationController::class, 'approve']);
            Route::patch('reservations/{reservation}/reject', [ReservationController::class, 'reject']);
        });
    });
});
