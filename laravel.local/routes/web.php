<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;

Route::get('/', [UserController::class, 'show']);
Route::get('/m1', [UserController::class, 'm1']);
Route::get('/m2', [UserController::class, 'm2']);
Route::get('/m3', [UserController::class, 'm3']);