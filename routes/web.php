<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\GalleryController; 
use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Route;

// CRUD Routes for Gallery
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/gallery/create', [GalleryController::class, 'create'])->name('gallery.create');
Route::post('/gallery', [GalleryController::class, 'store'])->name('gallery.store');
Route::get('/gallery/{id}', [GalleryController::class, 'show'])->name('gallery.show');

// CRUD Routes for Attendance (Sistem Absensi Mahasiswa)
Route::prefix('attendance')->group(function () {
    Route::get('/', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('/create', [AttendanceController::class, 'create'])->name('attendance.create');
    Route::post('/', [AttendanceController::class, 'store'])->name('attendance.store');
    Route::get('/{id}', [AttendanceController::class, 'show'])->name('attendance.show');
    Route::get('/{id}/edit', [AttendanceController::class, 'edit'])->name('attendance.edit');
    Route::put('/{id}', [AttendanceController::class, 'update'])->name('attendance.update');
    Route::delete('/{id}', [AttendanceController::class, 'destroy'])->name('attendance.destroy');
});