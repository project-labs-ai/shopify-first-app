<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $shop = $this->shopify::shopInfo();

        return view('pages.dashboard', compact('shop'));
    }
}
