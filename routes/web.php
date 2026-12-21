<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/program-studi', [PublicController::class, 'studyPrograms'])->name('study-programs.index');
Route::get('/fasilitas', [PublicController::class, 'facilities'])->name('facilities.index');
Route::get('/berita', [PublicController::class, 'posts'])->name('posts.index');
Route::get('/berita/{slug}', [PublicController::class, 'postDetail'])->name('posts.show');
Route::get('/perangkat-ajar', [PublicController::class, 'teachingMaterials'])->name('teaching-materials.index');
Route::get('/perangkat-ajar/{slug}', [PublicController::class, 'teachingMaterialDetail'])->name('teaching-materials.show');
Route::get('/perangkat-ajar/{slug}/unduh', [PublicController::class, 'downloadTeachingMaterial'])->name('teaching-materials.download');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
