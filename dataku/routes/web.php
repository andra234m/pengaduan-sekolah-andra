<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ProfileController;

// Homepage
Route::get('/', function () {
    return view('welcome');
});

// Semua user yang sudah login & verified email
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard user biasa
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Khusus superadmin
    Route::middleware(['role:superadmin'])->group(function () {
        Route::get('/admin-dashboard', [AdminDashboardController::class, 'index'])
            ->name('admin.dashboard');
    });

});

require __DIR__.'/auth.php';
