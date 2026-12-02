<?php

use App\Http\Controllers\Admin\AlbumController as AdminAlbumController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PhotoController as AdminPhotoController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PhotoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/galeri/{album:slug}', [GalleryController::class, 'show'])->name('gallery.show');
Route::get('/foto/{photo}', [PhotoController::class, 'show'])->name('photos.show');
Route::post('/foto/{photo}/like', [PhotoController::class, 'toggleLike'])->name('photos.like')->middleware('throttle:30,1');
Route::post('/foto/{photo}/komentar', [PhotoController::class, 'comment'])->name('photos.comment')->middleware('throttle:10,1');
Route::get('/tentang', [PageController::class, 'about'])->name('about');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:6,1');
    Route::get('/daftar', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'register'])->middleware('throttle:6,1');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'can:access-admin'])
    ->scopeBindings()
    ->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('albums', AdminAlbumController::class)->except(['show']);

        Route::get('albums/{album}/photos', [AdminPhotoController::class, 'index'])->name('photos.index');
        Route::get('albums/{album}/photos/create', [AdminPhotoController::class, 'create'])->name('photos.create');
        Route::post('albums/{album}/photos', [AdminPhotoController::class, 'store'])->name('photos.store');
        Route::get('albums/{album}/photos/{photo}/edit', [AdminPhotoController::class, 'edit'])->name('photos.edit');
        Route::put('albums/{album}/photos/{photo}', [AdminPhotoController::class, 'update'])->name('photos.update');
        Route::delete('albums/{album}/photos/{photo}', [AdminPhotoController::class, 'destroy'])->name('photos.destroy');
    });
