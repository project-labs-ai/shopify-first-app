<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['verify.shopify'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('home');
    Route::get('/products', [ProductController::class, 'index'])->name('products');
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers');
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::get('/settings/theme', [SettingsController::class, 'getTheme'])->name('settings.theme.get');
    Route::post('/settings/theme', [SettingsController::class, 'saveTheme'])->name('settings.theme.save');
    Route::get('/settings/theme/status', [SettingsController::class, 'getThemeStatus'])->name('settings.theme.status');
    Route::post('/settings/theme/{themeId}/install', [SettingsController::class, 'installTheme'])->name('settings.theme.install');
    Route::delete('/settings/theme/{themeId}/install', [SettingsController::class, 'uninstallTheme'])->name('settings.theme.uninstall');
});
