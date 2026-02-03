<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        // Logic user, misal booking
        return view('user/dashboard');
    }
}