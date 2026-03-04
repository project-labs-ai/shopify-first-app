<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['verify.shopify'])->group(function () {
    Route::get('/', function () {
        return view('pages.dashboard');
    })->name('home');

    Route::get('/products', function () {
        return view('pages.products');
    })->name('products');

    Route::get('/customers', function () {
        return view('pages.customers');
    })->name('customers');

    Route::get('/analytics', function () {
        return view('pages.analytics');
    })->name('analytics');

    Route::get('/settings', function () {
        return view('pages.settings');
    })->name('settings');
});