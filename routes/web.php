<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard/admin', fn () => view('dashboard.admin'))
        ->middleware('role:ADMIN')
        ->name('dashboard.admin');

    Route::get('/dashboard/user', fn () => view('dashboard.user'))
        ->middleware('role:USER')
        ->name('dashboard.user');

    Route::get('/dashboard/keuangan', fn () => view('dashboard.keuangan'))
        ->middleware('role:KEUANGAN')
        ->name('dashboard.keuangan');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

require __DIR__.'/admin.php';
