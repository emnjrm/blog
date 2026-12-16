<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\BlogDetailController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\TrashController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/users');

Route::resource('users', UserController::class)->except('show');
Route::resource('blogs', BlogController::class)->except('show');

Route::get('/blogs/{blog}', [BlogDetailController::class, 'show'])
    ->name('blogs.show');

Route::post('/blogs/{blog}/comments', [CommentController::class, 'store'])
    ->name('comments.store');
Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])
    ->name('comments.destroy');

Route::get('/trash', [TrashController::class, 'index'])
    ->name('trash.index');
Route::post('/trash/users/{id}/restore', [TrashController::class, 'restoreUser'])
    ->name('trash.users.restore');
Route::delete('/trash/users/{id}', [TrashController::class, 'forceDeleteUser'])
    ->name('trash.users.force');
Route::post('/trash/blogs/{id}/restore', [TrashController::class, 'restoreBlog'])
    ->name('trash.blogs.restore');
Route::delete('/trash/blogs/{id}', [TrashController::class, 'forceDeleteBlog'])
    ->name('trash.blogs.force');