<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ExampleController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::get('/example', [ExampleController::class, 'index']);
});
