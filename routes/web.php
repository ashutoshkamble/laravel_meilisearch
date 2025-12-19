<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/search', [PostController::class, 'index'])->name('posts.index');
Route::get('/search-posts', [PostController::class, 'search'])->name('posts.search');
