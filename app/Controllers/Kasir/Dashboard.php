<?php

namespace App\Controllers\Kasir;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        // Logic kasir, misal transaksi
        return view('kasir/dashboard');
    }
}