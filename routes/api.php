<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\TokenController;
use App\Http\Controllers\LiveStreamController;

Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    // User
    Route::get('/user', [UserController::class, 'me']);

    // Posts
    Route::get('/posts', [PostController::class, 'index']);
    Route::post('/posts', [PostController::class, 'store']);
    Route::post('/posts/{id}/unlock', [PostController::class, 'unlock']);

    // Follows
    Route::post('/follow/{id}', [FollowController::class, 'follow']);
    Route::post('/unfollow/{id}', [FollowController::class, 'unfollow']);

    // Subscriptions
    Route::post('/subscribe/{creatorId}', [SubscriptionController::class, 'subscribe']);

    // Tokens
    Route::post('/tokens/buy', [TokenController::class, 'buy']);
    Route::post('/tokens/transfer', [TokenController::class, 'transfer']);

    // Live streaming
    Route::post('/stream/start', [LiveStreamController::class, 'start']);
    Route::post('/stream/{id}/tip', [LiveStreamController::class, 'tip']);
});
