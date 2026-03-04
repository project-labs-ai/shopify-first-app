<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('app');
})->middleware(['verify.shopify'])->name('home');
