<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\WorkProgramController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\ProfileController;

//halaman beranda
Route::get('/', [HomeController::class, 'index'])->name('home');

//halaman profil dan struktur organisasi
Route::get('/profil', [ProfileController::class, 'index'])->name('profile.index');
Route::get('/kabinet', [DepartmentController::class, 'index'])->name('departments.index');

//halaman program kerja
Route::get('/program-kerja', [WorkProgramController::class, 'index'])->name('work-programs.index');

//halaman pusat informasi dan berita
Route::get('/informasi', [PostController::class, 'index'])->name('posts.index');
Route::get('/informasi/{slug}', [PostController::class, 'show'])->name('posts.show');

//halaman galeri foto
Route::get('/galeri', [GalleryController::class, 'index'])->name('galleries.index');

//halaman official store
Route::get('/store', [ProductController::class, 'index'])->name('products.index');
Route::get('/store/{slug}', [ProductController::class, 'show'])->name('products.show');

//formulir feedback/kontak 
Route::post('/feedback', [FeedbackController::class, 'store'])
    ->middleware('throttle:3,1') // Maksimal 3 kali kirim per menit
    ->name('feedback.store');
