<?php

namespace App\Http\Controllers;

use App\Helpers\Shopify\ShopifyShop;

class DashboardController extends Controller
{
    public function index()
    {
        $shop = ShopifyShop::info();

        return view('pages.dashboard', compact('shop'));
    }
}
