<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        // Logic admin, misal: $data['users'] = (new User())->findAll();
        return view('admin/dashboard'); // Pass $data jika perlu: view('admin/dashboard', $data)
    }
}