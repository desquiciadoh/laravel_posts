<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostsController;

Route::get('/posts', [PostsController::class, 'index'])->name('post.index');
Route::get('/post/{id}', [PostsController::class, 'show'])->name('post.show');

Route::get('/posts/find', [PostsController::class, 'find'])->name('post.find');
Route::post('/posts/find', [PostsController::class, 'read'])->name('post.read');

Route::middleware(['auth'])->group(function () {

    Route::get('/posts/admin', [PostsController::class, 'admin'])->name('post.admin');

    Route::get('/posts/create', [PostsController::class, 'create'])->name('post.create');
    Route::post('/posts', [PostsController::class, 'store'])->name('post.store');

    Route::get('/posts/edit', [PostsController::class, 'edit'])->name('post.edit');
    Route::patch('/posts/update', [PostsController::class, 'update'])->name('post.update');

    Route::get('/posts/delete', [PostsController::class, 'deletePage'])->name('post.delete');
    Route::delete('/posts/destroy', [PostsController::class, 'destroy'])->name('post.destroy');

    Route::get('/posts/restore', [PostsController::class, 'restorePage'])->name('post.restore.page');
    Route::post('/posts/restore', [PostsController::class, 'restore'])->name('post.restore');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
