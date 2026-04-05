<?php

use App\Http\Controllers\Api\WishlistController;
use Illuminate\Support\Facades\Route;

Route::middleware(['storefront.cors'])->prefix('wishlist')->group(function () {
    Route::get('/',              [WishlistController::class, 'index']);
    Route::post('/',             [WishlistController::class, 'toggle']);
    Route::delete('/{productId}',[WishlistController::class, 'destroy'])->whereNumber('productId');
    Route::options('/{any?}',    fn () => response('', 204))->where('any', '.*');
});
