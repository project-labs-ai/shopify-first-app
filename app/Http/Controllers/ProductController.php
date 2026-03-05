<?php

namespace App\Http\Controllers;

class ProductController extends Controller
{
    public function index()
    {
        $products = $this->shopify::products();

        return view('pages.products', compact('products'));
    }
}
