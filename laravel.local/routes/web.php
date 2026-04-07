<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;


Route::get('/post/{id}', [UserController::class, 'show'
]);
Route::get('/user/all', [UserController::class, 'all'
]);
Route::get('/user/city/{name}', [UserController::class, 'city'
]);
Route::get('/user2/{name}', [UserController::class, 'name'
]);
Route::get('/user/{id}', [UserController::class, 'show'
]);
