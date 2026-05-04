<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\PhotoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PhotoController::class, 'home'])->name('home');
Route::get('/galeri', [PhotoController::class, 'index'])->name('photos.index');
Route::get('/album', [AlbumController::class, 'index'])->name('albums.index');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/dashboard/foto', [PhotoController::class, 'manage'])->name('photos.manage');
    Route::get('/dashboard/album', [AlbumController::class, 'manage'])->name('albums.manage');
    Route::get('/album/tambah', [AlbumController::class, 'create'])->name('albums.create');
    Route::post('/album', [AlbumController::class, 'store'])->name('albums.store');
    Route::get('/album/{album}/hapus', [AlbumController::class, 'delete'])->name('albums.delete');
    Route::get('/album/{album}/edit', [AlbumController::class, 'edit'])->name('albums.edit');
    Route::put('/album/{album}', [AlbumController::class, 'update'])->name('albums.update');
    Route::delete('/album/{album}', [AlbumController::class, 'destroy'])->name('albums.destroy');
    Route::get('/foto/tambah', [PhotoController::class, 'create'])->name('photos.create');
    Route::post('/foto', [PhotoController::class, 'store'])->name('photos.store');
    Route::get('/foto/{photo}/hapus', [PhotoController::class, 'delete'])->name('photos.delete');
    Route::get('/foto/{photo}/edit', [PhotoController::class, 'edit'])->name('photos.edit');
    Route::put('/foto/{photo}', [PhotoController::class, 'update'])->name('photos.update');
    Route::post('/foto/{photo}/album', [PhotoController::class, 'updateAlbum'])->name('photos.album.update');
    Route::post('/foto/{photo}/suka', LikeController::class)->name('photos.like');
    Route::post('/foto/{photo}/komentar', [CommentController::class, 'store'])->name('photos.comments.store');
    Route::delete('/foto/{photo}', [PhotoController::class, 'destroy'])->name('photos.destroy');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::get('/foto/{photo}', [PhotoController::class, 'show'])
    ->whereNumber('photo')
    ->name('photos.show');

Route::get('/album/{album}', [AlbumController::class, 'show'])->name('albums.show');
