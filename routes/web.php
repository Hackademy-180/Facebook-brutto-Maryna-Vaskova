<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FavoriteController;

Route::get('/', function () {
    return view('welcome');
});

// Homepage
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Tutti i posts
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');

// Form per creare un nuovo post
Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');

// Salva il nuovo post
Route::post('/posts', [PostController::class, 'store'])->name('posts.store');

// Mostra un singolo post (detalio)
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');

// Edit post
Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->middleware('auth')->name('posts.edit');

// Update post
Route::put('/posts/{post}', [PostController::class, 'update'])->middleware('auth')->name('posts.update');

// Delete post
Route::delete('/posts/{post}', [PostController::class, 'destroy'])->middleware('auth')->name('posts.destroy');


// Profile routes
Route::get('/profiles/create', [ProfileController::class, 'create'])->name('profiles.create');
Route::post('/profiles', [ProfileController::class, 'store'])->name('profiles.store');
Route::get('/profiles/{profile}', [ProfileController::class, 'show'])->name('profiles.show');
Route::get('/profiles/{profile}/edit', [ProfileController::class, 'edit'])->name('profiles.edit');
Route::put('/profiles/{profile}', [ProfileController::class, 'update'])->name('profiles.update');

// Comment routes
Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');

Route::get('/comments/{comment}/edit', [CommentController::class, 'edit'])->name('comments.edit');

Route::put('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');

Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

// Favorite routes
Route::post('/posts/{post}/favorite', [FavoriteController::class, 'toggle'])->name('posts.favorite');
Route::get('/favorites', [PostController::class, 'favorites'])->name('posts.favorites')->middleware('auth');
