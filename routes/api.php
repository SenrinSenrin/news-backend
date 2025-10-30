<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\NewsCategoryController;
use App\Http\Controllers\Api\NewsArticlesController;

// 👤 User Registration
Route::post('/register', [AuthController::class, 'register']);

// 🔐 User Login
Route::post('/login', [AuthController::class, 'login']);

// 🚪 User Logout (protected route)
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

// News Categories API
Route::prefix('news-categories')->group(function () {
    Route::get('/', [NewsCategoryController::class, 'index']); // Get all categories
    Route::get('/{newsCategory}', [NewsCategoryController::class, 'show']); // Get a single category
    Route::post('/store', [NewsCategoryController::class, 'store']); // Create category
    Route::post('/update/{newsCategory}', [NewsCategoryController::class, 'update']); // Update category
    Route::delete('/destroy/{newsCategory}', [NewsCategoryController::class, 'destroy']); // Delete category
});

// ✅ Group under 'news-articles' prefix
Route::prefix('news-articles')->group(function () {
    Route::get('/', [NewsArticlesController::class, 'index']);             // Get all articles
    Route::get('/{id}', [NewsArticlesController::class, 'show']);          // Get one article
    Route::post('/store', [NewsArticlesController::class, 'store']);       // Create new article
    Route::post('/update/{id}', [NewsArticlesController::class, 'update']); // Update article
    Route::delete('/destroy/{id}', [NewsArticlesController::class, 'destroy']); // Delete article
});

// 👤 Get Authenticated User (protected)
Route::middleware('auth:sanctum')->get('/user', function ($request) {
    return $request->user();
});
