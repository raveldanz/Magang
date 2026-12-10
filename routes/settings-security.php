<?php

use App\Http\Controllers\Admin\Settings\SampleDataController;
use App\Http\Controllers\Admin\Settings\SecurityToolsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'super_admin'])
    ->prefix('admin/pengaturan-sistem/keamanan')
    ->name('admin.system_settings.security.')
    ->group(function (): void {
        Route::post('/data-pribadi/bersihkan', [SecurityToolsController::class, 'purgePersonalFiles'])
            ->middleware('throttle:5,1')->name('purge_personal_files');
        Route::post('/cadangan', [SecurityToolsController::class, 'createBackup'])
            ->middleware('throttle:5,1')->name('backup_create');
        Route::get('/cadangan/{file}', [SecurityToolsController::class, 'downloadBackup'])
            ->where('file', '[A-Za-z0-9_.-]+\.sql')->name('backup_download');
    });

// Bersihkan data contoh (akun peserta, pembimbing kampus, dan admin kampus buatan demo).
Route::middleware(['auth', 'super_admin'])
    ->prefix('admin/pengaturan-sistem/data-contoh')
    ->name('admin.system_settings.sample_data.')
    ->group(function (): void {
        Route::get('/', [SampleDataController::class, 'index'])->name('index');
        Route::post('/pratinjau', [SampleDataController::class, 'preview'])->name('preview');
        Route::delete('/', [SampleDataController::class, 'destroy'])->middleware('throttle:3,1')->name('destroy');
    });
