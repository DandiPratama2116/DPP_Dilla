<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\TempatController;

// === USER ===
Route::get('/', [\App\Http\Controllers\User\HomeController::class, 'index'])->name('home');
Route::get('/contact', [\App\Http\Controllers\User\HomeController::class, 'contact'])->name('contact');
Route::get('/about', [\App\Http\Controllers\User\HomeController::class, 'about'])->name('about');
Route::get('/detail/{id}', [\App\Http\Controllers\User\HomeController::class, 'detail'])->name('detail');

// === AUTHENTICATION ===
Route::get('/admin/login', [AuthController::class, 'index'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'authenticate'])->name('admin.authenticate');
Route::get('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');


Route::get('/admin/tempat', [TempatController::class, 'index'])
    ->name('admin.tempat.index');

Route::post('/admin/tempat', [TempatController::class, 'store'])
    ->name('admin.tempat.store'); 

Route::put('/admin/tempat/{id}', [TempatController::class, 'update'])
    ->name('admin.tempat.update');

Route::delete('/admin/tempat/{id}', [TempatController::class, 'destroy'])
    ->name('admin.tempat.destroy');
