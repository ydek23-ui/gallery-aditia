<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PhotoController;
use App\Http\Controllers\GalleryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GalleryController::class, 'index'])->name('gallery');

Route::get('/photos/likes', [GalleryController::class, 'likes'])->name('photos.likes');
Route::post('/photos/{photo}/like', [GalleryController::class, 'toggleLike'])
    ->middleware('throttle:60,1')
    ->name('photos.like');
Route::get('/photos/{photo}/comments', [GalleryController::class, 'comments'])->name('photos.comments');
Route::post('/photos/{photo}/comments', [GalleryController::class, 'storeComment'])
    ->middleware('throttle:20,1')
    ->name('photos.comments.store');

Route::get('/admin/login', [AuthController::class, 'showLogin'])
    ->middleware('guest')
    ->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])
    ->middleware(['guest', 'throttle:8,1'])
    ->name('admin.login.store');

Route::middleware(['auth', 'is_admin'])->prefix('admin')->group(function () {
    Route::get('/', DashboardController::class)->name('admin.dashboard');

    Route::post('/photos', [PhotoController::class, 'store'])->name('admin.photos.store');
    Route::put('/photos/{photo}', [PhotoController::class, 'update'])->name('admin.photos.update');
    Route::delete('/photos/{photo}', [PhotoController::class, 'destroy'])->name('admin.photos.destroy');

    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('admin.comments.destroy');

    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    Route::get('/profil', [AuthController::class, 'showProfile'])->name('admin.profile');
    Route::put('/profil', [AuthController::class, 'updateProfile'])->name('admin.profile.update');
});
