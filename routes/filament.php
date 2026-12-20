<?php

use App\Http\Controllers\Filament\LocaleController;
use App\Http\Controllers\Filament\MediaDownloadController;
use App\Http\Controllers\Filament\SitemapController;

/**
 * Admin filament routes
 */

// Locale switcher
Route::post('/locale/{locale}', [LocaleController::class, 'update'])
    ->name('locale.update');

// Media download
Route::middleware(['can:view media'])->group(function () {
    Route::get('/media/{record}/download', MediaDownloadController::class)
        ->name('resources.media.download');
});

// Sitemap generation
Route::middleware(['can:edit settings'])->group(function () {
    Route::post('/sitemap/generate', SitemapController::class)
        ->name('sitemap.generate');
});

// Admin manual download
Route::middleware(['can:access brandbook'])->group(function () {
    Route::get('/manual/download', function () {
        $manualPath = base_path('ADMIN-MANUAL.pdf');
        abort_unless(is_file($manualPath), 404);

        return response()->download($manualPath, 'STICKLER-ADMIN-MANUAL.pdf');
    })->name('manual.download');
});
