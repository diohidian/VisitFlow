<?php

use App\Http\Controllers\Api\ActivityController;
use App\Http\Controllers\Api\EntityController;
use App\Http\Controllers\Api\SalesController;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/activity', [ActivityController::class, 'index']);
Route::post('/activity', [ActivityController::class, 'store']);
Route::put('/activity/{id}', [ActivityController::class, 'updateStatus']);
Route::delete('/activity/{id}', [ActivityController::class, 'delete']);

Route::get('/entity', [EntityController::class, 'index']);
Route::get('/sales', [SalesController::class, 'index']);

// Route untuk user authentication (login, logout)
Route::post('/login', [AuthController::class, 'login']);
