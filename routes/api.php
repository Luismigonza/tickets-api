<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TicketController;
use App\Http\Controllers\Api\DeviceController;
use Illuminate\Support\Facades\Route;

// Rutas públicas - con rate limit estricto
Route::middleware('throttle:auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// Rutas protegidas - requieren token + rate limit normal
Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {

    // Auth
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('me', [AuthController::class, 'me']);

    // Tickets
    Route::apiResource('tickets', TicketController::class);

    // Devices
    Route::apiResource('devices', DeviceController::class)->only(['index', 'show', 'store']);
    Route::post('devices/assign', [DeviceController::class, 'assign']);

    Route::get('test-error', function () {
        throw new \Exception('Error de prueba para Discord');
    });
});
