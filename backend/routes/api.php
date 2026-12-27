<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TaskController;

Route::get('/status');

// User routes
Route::post('/user/login', [UserController::class, 'login']);
Route::post('/user/register', [UserController::class, 'register']);
Route::get('/user/show/{id}', [UserController::class, 'show']);
Route::put('/user/update/basic', [UserController::class, 'updateDataBasic']);
Route::put('/user/update/password', [UserController::class, 'updatePassword']);
Route::put('/user/update/nick', [UserController::class, 'updateNick']);

// Quest routes
Route::get('/task/{user}', [TaskController::class, 'index']);
Route::post('/task/create', [TaskController::class, 'create']);
Route::put('/task/update', [TaskController::class, 'update']);
Route::get('/task/show/{user}/{task}', [TaskController::class, 'show']);
Route::patch('/task/check/{user}/{task}', [TaskController::class, 'check']);
Route::patch('/task/failed/{user}/{task}', [TaskController::class, 'fail']);
