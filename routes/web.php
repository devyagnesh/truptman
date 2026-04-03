<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;

Route::middleware(['guest'])->group(function () {
    Route::get('/', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'postLogin'])->name('postLogin');
    Route::get('/register', [AuthController::class, 'viewRegister'])->name('register');
    Route::post('/postRegister', [AuthController::class, 'postRegister'])->name('postRegister');
});

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::middleware(['auth'])->group(function () {

    /**
     * Categories
     */
    Route::get('categories/data', [CategoryController::class, 'data'])->name('categories.data');
    Route::resource('categories', CategoryController::class);

    Route::get('tags/data', [TagController::class, 'data'])->name('tags.data');
    Route::resource('tags', TagController::class);

    Route::get('posts/data', [PostController::class, 'data'])->name('posts.data');
    Route::get('posts/{post}/preview', [PostController::class, 'preview'])->name('posts.preview');
    Route::resource('posts', PostController::class)->except(['show']);



    /**
     * Logout
     */
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    /**
     * Dashboard
     */
    Route::get('/dashboard', function () {
        return view('pages.dashboard.index');
    })->name('dashboard');
});
