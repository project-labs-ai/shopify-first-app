<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

abstract class Controller
{
    protected User $shop;

    public function __construct()
    {
        /** @var User */
        $this->shop = Auth::user();
    }
}
