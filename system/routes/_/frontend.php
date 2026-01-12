<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\Backend\AuthController;
use App\Http\Controllers\Frontend\BeritaController;
use App\Http\Controllers\Frontend\IndexController;
use App\Http\Controllers\Frontend\GaleriController;
use App\Http\Controllers\Frontend\AgendaController;
use App\Http\Controllers\Frontend\KontakController;
use App\Http\Controllers\Frontend\OrganisasiController;
use App\Http\Controllers\Frontend\SejarahController;
use App\Http\Controllers\Frontend\TentangController;

// halaman utama
Route::get('/', [IndexController::class, 'index']);
// halaman berita
Route::get('/berita', [BeritaController::class, 'index']);
Route::get('/berita/detail/{id}', [BeritaController::class, 'show']);
// halaman galeri
Route::get('/galeri', [GaleriController::class, 'index']);
// halaman agenda
Route::get('/agenda', [AgendaController::class, 'index']);
Route::get('/agenda/detail/{id}', [AgendaController::class, 'show']);
// halaman kontak
Route::get('/kontak', [KontakController::class, 'index']);
// halaman struktur organisasi
Route::get('/struktur-organisasi', [OrganisasiController::class, 'index']);
// halaman sejarah
Route::get('/sejarah', [SejarahController::class, 'index']);
// halaman tentang
Route::get('/tentang', [TentangController::class, 'index']);