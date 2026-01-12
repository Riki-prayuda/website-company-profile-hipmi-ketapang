<?php

use App\Http\Controllers\Backend\AdminController;
use App\Http\Controllers\Backend\AgendaController;
use App\Http\Controllers\Backend\BeritaController;
use App\Http\Controllers\Backend\GaleriController;
use App\Http\Controllers\Backend\StrukturOrganisasiController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\SlideFotoController;
use App\Http\Controllers\Backend\VisiMisiController;
use Illuminate\Support\Facades\Route;
use Symfony\Component\Routing\Router;

//dashboard
Route::get('/', [DashboardController::class, 'index']);



//agenda
Route::resource('agenda',AgendaController::class);
Route::put('draft-agenda/{agenda}', [AgendaController::class, 'draft'])->name('agenda.draft');
Route::put('post-agenda/{agenda}', [AgendaController::class, 'post'])->name('agenda.post');
//berita
Route::resource('berita',BeritaController::class);
Route::put('draft-berita/{berita}', [BeritaController::class, 'draft'])->name('berita.draft');
Route::put('post-berita/{berita}', [BeritaController::class, 'post'])->name('berita.post');
//struktur organisasi
Route::resource('struktur_organisasi',StrukturOrganisasiController::class);
//galeri
Route::resource('galeri',GaleriController::class);
Route::put('draft-galeri/{galeri}', [GaleriController::class, 'draft'])->name('galeri.draft');
Route::put('post-galeri/{galeri}', [GaleriController::class, 'post'])->name('galeri.post');
//admin
Route::resource('data_admin',AdminController::class);
//slide foto
Route::resource('slide_foto',SlideFotoController::class);
//visi misi
Route::resource('visi_misi',VisiMisiController::class);

