<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::middleware('permission:posts.view')->get('/posts', [PostController::class, 'index'])->name('posts.index');
    Route::middleware('permission:posts.create')->get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::middleware('permission:posts.create')->post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::middleware('permission:posts.view')->get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
    Route::middleware('permission:posts.update')->get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::middleware('permission:posts.update')->put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::middleware('permission:posts.delete')->delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
    
    Route::middleware('permission:posts.view')->get('/posts/trashed/list', [PostController::class, 'trashed'])->name('posts.trashed');
    Route::middleware('permission:posts.restore')->patch('/posts/{id}/restore', [PostController::class, 'restore'])->name('posts.restore');
    Route::middleware('permission:posts.forceDelete')->delete('/posts/{id}/force', [PostController::class, 'forceDelete'])->name('posts.forceDelete');
    Route::middleware('permission:posts.toggle')->patch('/posts/{post}/toggle-active', [PostController::class, 'toggleActive'])->name('posts.toggleActive');
});

require __DIR__.'/auth.php';
