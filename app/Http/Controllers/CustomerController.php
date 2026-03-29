<?php

namespace App\Http\Controllers;

use App\Helpers\Shopify\ShopifyCustomer;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = ShopifyCustomer::all();

        return view('pages.customers', compact('customers'));
    }
}
