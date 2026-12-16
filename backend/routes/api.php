<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TaskController;

Route::get('/status');

// User routes
Route::post('/user/login', [UserController::class, 'login']);
Route::post('/user/register', [UserController::class, 'register']);
Route::put('/user/update', [UserController::class, 'update']);
Route::get('/user/show/{id}', [UserController::class, 'show']);

// Quest routes
Route::get('/quest/{user}', [TaskController::class, 'index']);
Route::post('/quest/create', [TaskController::class, 'create']);
Route::put('/quest/update', [TaskController::class, 'update']);
Route::get('/quest/show/{user}/{quest}', [TaskController::class, 'show']);
Route::patch('/quest/check/{user}/{quest}', [TaskController::class, 'check']);
Route::patch('/quest/failed/{user}/{quest}', [TaskController::class, 'fail']);
