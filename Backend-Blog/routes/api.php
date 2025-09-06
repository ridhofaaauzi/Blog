<?php

use App\Http\Controllers\Api\Admin\PostController;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\User\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);

        // profile
        Route::get('/profile/{id}', [UserController::class, 'show']);
        Route::put('/profile/{id}/update', [UserController::class, 'update']);

        // posts
        Route::get('/post', [PostController::class, 'index']);
        Route::get('/post/{post}', [PostController::class, 'show']);
        Route::post('/post', [PostController::class, 'store']);
        Route::put('/post/{post}', [PostController::class, 'update']);
        Route::delete('/post/{post}', [PostController::class, 'destroy']);
    });
});
