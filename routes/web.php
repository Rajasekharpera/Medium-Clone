<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FollowerController;
use App\Http\Controllers\PublicProfileController;

// Public Home
Route::get('/', function () {
    return view('welcome');
});

// Public Profile (by username)
Route::get('/@{user:username}', [PublicProfileController::class, 'show'])
    ->name('profile.show');

// Authenticated Routes
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [PostController::class, 'index'])
        ->name('dashboard');

    Route::get('/post/create', [PostController::class, 'create'])
        ->name('post.create');

    Route::post('/post/store', [PostController::class, 'store'])
        ->name('post.store');

    Route::get('/@{username}/{post:slug}', [PostController::class, 'show'])
        ->name('post.show');

    // Follow / Unfollow (AJAX)
    Route::post('/follow/{user}', [FollowerController::class, 'followUnfollow'])
        ->name('follow');
});

// Profile Settings
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
