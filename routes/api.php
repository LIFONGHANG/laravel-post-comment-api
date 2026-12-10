<?php

use App\Http\Controllers\PostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\UserController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('post', [PostController::class, 'store']);
Route::get('post', [PostController::class, 'index']);
Route::patch('post/{id}', [PostController::class, 'update']);
Route::delete('post/{id}', [PostController::class, 'destroy']);
Route::post('comment', [CommentController::class, 'commentstore']);
Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login'])
    ->middleware('throttle:5,1');
Route::post('/logout', [UserController::class, 'logout'])
    ->middleware('auth:sanctum');
