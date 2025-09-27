<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CvController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

// Homepage
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Auth routes
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

// Admin CV dashboard (HTML page)
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/cv', [CvController::class, 'index'])->name('cv.index');
});

// NEW: API endpoint — must be logged in and admin
Route::middleware(['auth'])->get('/api', [CvController::class, 'api'])->name('cv.api');