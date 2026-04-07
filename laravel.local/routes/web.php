<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ZController;
// use App\Http\Controllers\TestController;


// Route::get('/',[TestController::class, 'show']);
Route::get('/show',[ZController::class, 'show']);
Route::get('/show2',[ZController::class, 'show2']);
Route::get('/show3',[ZController::class, 'show3']);
Route::get('/show4',[ZController::class, 'show4']);