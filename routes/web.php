<?php

use App\Http\Controllers\CategoryController;
use App\Models\Category;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('categories', CategoryController::class);

Route::resource('comments', CommentController::class);

Route::resource('posts', PostController::class);

Route::resource('tags', TagController::class);

Route::resource('users', UserController::class);