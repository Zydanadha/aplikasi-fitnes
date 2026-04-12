<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // Belum login
        if (!$session->has('user_id') && !$session->has('logged_in')) {
            return redirect()->to('/login');
        }

        // Cek role
        $userRole = $session->get('role');
        if (empty($arguments) || !in_array($userRole, $arguments)) {
            return redirect()->to('/unauthorized');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Kosong
    }
}