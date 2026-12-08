<?php

use App\Http\Controllers\Admin\Settings\AnnouncementController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'super_admin'])
    ->prefix('admin/pengaturan-sistem/pengumuman')
    ->name('admin.system_settings.announcements.')
    ->group(function (): void {
        Route::get('/', [AnnouncementController::class, 'index'])->name('index');
        Route::get('/buat', [AnnouncementController::class, 'create'])->name('create');
        Route::post('/', [AnnouncementController::class, 'store'])->name('store');
        Route::get('/{announcement}/ubah', [AnnouncementController::class, 'edit'])->whereNumber('announcement')->name('edit');
        Route::put('/{announcement}', [AnnouncementController::class, 'update'])->whereNumber('announcement')->name('update');
    });
