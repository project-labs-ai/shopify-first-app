<?php

namespace App\Http\Controllers;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = $this->shopify::customers();

        return view('pages.customers', compact('customers'));
    }
}
