<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
// Example test route (optional)
Route::get('/test', function () {
    return response()->json(['message' => 'API working!']);
});

// Register route
Route::post('/auth/login', [AuthController::class, 'login']);

Route::post('/auth/register', [AuthController::class, 'register']);
Route::get('/users', [UserController::class, 'index']);
Route::post('/login', [AuthController::class, 'login']);
Route::patch('/users/{id}/status', [UserController::class, 'updateStatus']);