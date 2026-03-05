<?php

namespace App\Http\Controllers;

use App\Helpers\ShopifyData;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

abstract class Controller
{
    protected User $shop;
    protected ShopifyData $shopify;

    public function __construct()
    {
        /** @var User */
        $this->shop = Auth::user();
        $this->shopify = new ShopifyData();
    }
}
