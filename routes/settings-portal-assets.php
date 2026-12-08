<?php

use App\Http\Controllers\Admin\Settings\PortalAssetController as AdminPortalAssetController;
use App\Http\Controllers\PortalAssetController;
use App\Support\PortalAssets;
use Illuminate\Support\Facades\Route;

Route::get('/aset-portal/{slot}/{version}', [PortalAssetController::class, 'image'])
    ->whereIn('slot', array_keys(PortalAssets::IMAGES))->where('version', '[a-f0-9-]+\.(png|jpg|webp)')
    ->name('portal-assets.image');

Route::get('/bantuan/panduan', [PortalAssetController::class, 'guide'])
    ->middleware('auth')->name('portal-assets.guide');

Route::middleware(['auth', 'super_admin'])->prefix('admin/pengaturan-sistem/identitas/aset')->name('admin.system_settings.portal_assets.')
    ->group(function (): void {
        $slots = array_keys(PortalAssets::IMAGES + PortalAssets::GUIDES);

        Route::post('/{slot}', [AdminPortalAssetController::class, 'store'])->whereIn('slot', $slots)->name('store');
        Route::delete('/{slot}', [AdminPortalAssetController::class, 'destroy'])->whereIn('slot', $slots)->name('destroy');
        Route::get('/{slot}', [AdminPortalAssetController::class, 'previewGuide'])->whereIn('slot', array_keys(PortalAssets::GUIDES))->name('guide');
    });
