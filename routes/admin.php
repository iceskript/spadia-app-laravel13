<?php

use App\Http\Controllers\Admin\StandarBiayaController;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:ADMIN'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('standar-biaya', StandarBiayaController::class);
});