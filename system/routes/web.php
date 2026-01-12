<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\Backend\AuthController;
use App\Http\Controllers\Frontend\BeritaController;
use App\Http\Controllers\Frontend\IndexController;


Route::prefix('/')
    ->group(function () {
        include "_/frontend.php";
    });
    
Route::prefix('backend')
    ->middleware(AdminMiddleware::class)
    ->group(function () {
        include "_/backend.php";
    });
Route::get('/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/login', [AuthController::class, 'login'])->name('admin.login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('admin.logout');