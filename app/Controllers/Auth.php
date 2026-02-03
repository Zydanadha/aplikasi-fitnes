<?php

namespace App\Controllers;

use App\Models\User;
use CodeIgniter\HTTP\RedirectResponse;

class Auth extends BaseController
{
public function login()
{
    if ($this->request->getMethod(true) !== 'POST') {
        return view('auth/login');
    }

    $email    = $this->request->getPost('email');
    $password = $this->request->getPost('password');

    $model = new User();
    $user  = $model->where('email', $email)->first();

    if ($user && $model->verifyPassword($password, $user['password'])) {
        // Set session
        session()->set([
            'user_id'   => $user['id'],
            'role'      => $user['role'],
            'is_logged_in' => true  // tambahan untuk mudah cek login
        ]);

        // Regenerate session ID (keamanan tambahan)
        session()->regenerate();

        // Redirect ke dashboard sesuai role
        return $this->redirectBasedOnRole();
    }

    // Gagal → kembali ke login dengan pesan
    return redirect()->back()
        ->withInput()
        ->with('error', 'Email atau password salah');
}

public function register()
{
    if ($this->request->getMethod(true) !== 'POST') {
        return view('auth/register');
    }

    $rules = [
        'username' => 'required|min_length[3]|max_length[100]|is_unique[users.username]',
        'email'    => 'required|valid_email|is_unique[users.email]',
        'password' => 'required|min_length[6]',
        'role'     => 'required|in_list[user,kasir,admin]',
    ];

    if (! $this->validate($rules)) {
        return redirect()->back()
            ->withInput()
            ->with('errors', $this->validator->getErrors());
    }

    $model = new \App\Models\User();

    $data = [
        'username' => $this->request->getPost('username'),
        'email'    => $this->request->getPost('email'),
        'password' => $this->request->getPost('password'),
        'role'     => $this->request->getPost('role'),
    ];

    if ($model->insert($data)) {
        return redirect()->to('/login')
            ->with('success', 'Registrasi berhasil! Silakan login.');
    }

    return redirect()->back()
        ->with('error', 'Gagal menyimpan data. Silakan coba lagi.')
        ->withInput();
}

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    public function unauthorized()
    {
        return view('auth/unauthorized');
    }

    private function redirectBasedOnRole(): RedirectResponse
    {
        switch (session()->get('role')) {
            case 'admin': return redirect()->to('/admin/dashboard');
            case 'kasir': return redirect()->to('/kasir/dashboard');
            case 'user': return redirect()->to('/user/dashboard');
            default: return redirect()->to('/login');
        }
    }
}