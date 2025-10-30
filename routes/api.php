<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Mail;
use App\Mail\AccountStatusMail;

// Example test route (optional)
Route::get('/test', function () {
    return response()->json(['message' => 'API working!']);
});

// Register route
Route::post('/auth/login', [AuthController::class, 'login']);

Route::post('/auth/register', [AuthController::class, 'register']);
Route::get('/users', [UserController::class, 'index']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::put('/users/{user_id}/status', [UserController::class, 'updateStatus']);
});

Route::patch('/users/{user_id}/status', [UserController::class, 'updateStatus']);

Route::get('/test-mail', function() {
    try {
        Mail::raw('This is a test email', function($message) {
            $message->to('cusojames@gmail.com')
                    ->subject('Test SMTP Email');
        });
        return response()->json(['success' => true, 'message' => 'Mail sent!']);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()]);
    }
});
// Update user personal details
Route::put('/users/{user_id}', [UserController::class, 'update']);

    
