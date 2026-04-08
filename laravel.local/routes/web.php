<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/post/{id}', [PostController::class, 'show'])->name('posts.show');
Route::get('/create-post', [PostController::class, 'create'])->name('posts.create');
Route::post('/create-post', [PostController::class, 'store'])->name('posts.store');
Route::get('/edit-post/{id}', [PostController::class, 'edit'])->name('posts.edit');
Route::post('/edit-post/{id}', [PostController::class, 'update'])->name('posts.update');
Route::post('/delete-post/{id}', [PostController::class, 'destroy'])->name('posts.destroy');