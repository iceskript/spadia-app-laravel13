<?php

use App\Http\Controllers\Admin\KodeAnggaranController;
use App\Http\Controllers\Admin\ManajemenAkunController;
use App\Http\Controllers\Admin\ReferensiDataController;
use App\Http\Controllers\Admin\StandarBiayaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PerjalananDinasController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'));

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return match (Auth::user()->role->value) {
            'ADMIN' => redirect()->route('dashboard.admin'),
            'KEUANGAN' => redirect()->route('dashboard.keuangan'),
            default => redirect()->route('dashboard.user'),
        };
    })->name('dashboard');

    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])
        ->middleware('role:ADMIN')
        ->name('dashboard.admin');
    Route::get('/dashboard/user', [DashboardController::class, 'user'])
        ->middleware('role:USER')
        ->name('dashboard.user');
    Route::get('/dashboard/keuangan', [DashboardController::class, 'keuangan'])
        ->middleware('role:KEUANGAN')
        ->name('dashboard.keuangan');

    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])
        ->name('notifications.read');
    Route::get('/dokumen/{dokumen}/download', [PerjalananDinasController::class, 'download_dokumen'])
        ->name('dokumen.download');
    Route::get('/perjalanan-dinas/{perjalananDina}/pdf', [PerjalananDinasController::class, 'cetak'])
        ->middleware('role:ADMIN,KEUANGAN')
        ->name('perjalanan-dinas.pdf');

    Route::middleware('role:ADMIN')->prefix('admin')->name('admin.')->group(function () {
        Route::get('referensi-data', [ReferensiDataController::class, 'index'])->name('referensi-data.index');
        Route::resource('perjalanan-dinas', PerjalananDinasController::class)
            ->parameters(['perjalanan-dinas' => 'perjalananDina'])
            ->except(['show']);
        Route::get('perjalanan-dinas/{perjalananDina}', [PerjalananDinasController::class, 'admin_show'])
            ->name('perjalanan-dinas.show');
        Route::post('perjalanan-dinas/{perjalananDina}/terbitkan', [PerjalananDinasController::class, 'terbitkan'])
            ->name('perjalanan-dinas.terbitkan');

        Route::resource('kode-anggaran', KodeAnggaranController::class)
            ->parameters(['kode-anggaran' => 'kodeAnggaran'])
            ->except(['create', 'show']);
        Route::resource('standar-biaya', StandarBiayaController::class)
            ->parameters(['standar-biaya' => 'standarBiaya'])
            ->except(['create', 'show']);
        Route::resource('akun', ManajemenAkunController::class)
            ->parameters(['akun' => 'user'])
            ->except(['create', 'show']);
    });

    Route::middleware('role:USER')->group(function () {
        Route::get('/perjalanan-saya', [PerjalananDinasController::class, 'user_index'])->name('perjalanan-saya');
        Route::get('/perjalanan-saya/{perjalananDina}', [PerjalananDinasController::class, 'user_show'])
            ->name('perjalanan-detail');
        Route::post('/perjalanan-saya/{perjalananDina}/realisasi', [PerjalananDinasController::class, 'update_realisasi'])
            ->name('perjalanan-dinas.update-realisasi');
        Route::post('/perjalanan-saya/{perjalananDina}/submit-verifikasi', [PerjalananDinasController::class, 'submit_verifikasi'])
            ->name('perjalanan-dinas.submit-verifikasi');
        Route::get('/perjalanan/{id}/docx', [PerjalananDinasController::class, 'exportDocx'])
            ->name('perjalanan.docx');
    });

    Route::prefix('verifikasi')->name('verifikasi.')->group(function () {
        Route::get('/', [PerjalananDinasController::class, 'verifikasi_index'])
            ->middleware('role:ADMIN,KEUANGAN')
            ->name('index');
        Route::post('/{perjalananDina}/{action}', [PerjalananDinasController::class, 'verifikasi_aksi'])
            ->middleware('role:KEUANGAN')
            ->whereIn('action', ['setujui', 'revisi'])
            ->name('aksi');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile/photo', [ProfileController::class, 'photo'])->name('profile.photo');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password-reset-link', [ProfileController::class, 'sendPasswordResetLink'])
        ->name('profile.password-reset-link');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
