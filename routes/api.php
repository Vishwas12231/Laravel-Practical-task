<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\TaskController;

Route::prefix('v1')->group(function () {

    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/logout', [AuthController::class, 'logout']);

        Route::apiResource('tasks', TaskController::class);

    });

    Route::middleware(['auth:sanctum', 'admin'])->group(function () {
        Route::delete('/v1/tasks/{id}/force-delete', [TaskController::class, 'forceDelete']);
    });

    Route::post('/v1/tasks/{id}/restore', [TaskController::class, 'restore'])
    ->middleware('auth:sanctum');

    Route::delete('/v1/tasks/{id}/force-delete', [TaskController::class, 'forceDelete'])
    ->middleware(['auth:sanctum', 'admin']);

});