<?php

use App\Http\Controllers\Api\ActivityController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\EntityController;
use App\Http\Controllers\Api\SalesController;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::get('/activity', [ActivityController::class, 'index']);
Route::get('/dashboard', [DashboardController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/entity', [EntityController::class, 'index']);
    Route::get('/sales', [SalesController::class, 'index']);

    Route::post('/activity', [ActivityController::class, 'store']);
    Route::put('/activity/{id}', [ActivityController::class, 'updateStatus']);
    Route::delete('/activity/{id}', [ActivityController::class, 'delete']);
});
