<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;

// --- PUBLIC ROUTES (Kahit sino pwedeng maka-access) ---
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/content', [ContentController::class, 'index']);
Route::get('/content/{id}', [ContentController::class, 'show']);
Route::get('/categories', [CategoryController::class, 'index']);

// --- TEMPORARY OPEN ROUTES (Dapat protected, pero open muna natin para sa testing) ---
// 1. Content Management
Route::post('/content', [ContentController::class, 'store']);
Route::put('/content/{id}', [ContentController::class, 'update']);
Route::delete('/content/{id}', [ContentController::class, 'destroy']);

// 2. Comment Management
Route::post('/comments', [CommentController::class, 'store']);
Route::delete('/comments/{id}', [CommentController::class, 'destroy']);

// 3. User Management
Route::get('/users', [AuthController::class, 'index']);
Route::delete('/users/{id}', [AuthController::class, 'deleteUser']);

// --- PROTECTED ROUTES (Gagamitin lang kapag okay na ang Sanctum) ---
Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});