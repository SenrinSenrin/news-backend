<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

// 👤 User Registration
Route::post('/register', [AuthController::class, 'register']);

// 🔐 User Login
Route::post('/login', [AuthController::class, 'login']);

// 🚪 User Logout (protected route)
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

// 👤 Get Authenticated User (protected)
Route::middleware('auth:sanctum')->get('/user', function ($request) {
    return $request->user();
});
