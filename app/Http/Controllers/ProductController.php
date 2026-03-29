<?php

namespace App\Http\Controllers;

use App\Helpers\Shopify\ShopifyProduct;

class ProductController extends Controller
{
    public function index()
    {
        $products = ShopifyProduct::all();

        return view('pages.products', compact('products'));
    }
}
