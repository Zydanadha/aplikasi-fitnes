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
                'user_id'      => $user['id'],
                'username'     => $user['username'],
                'role'         => $user['role'],
                'is_logged_in' => true
            ]);

            // Regenerate session ID untuk keamanan
            session()->regenerate();

            // Redirect sesuai role
            return $this->redirectBasedOnRole();
        }

        return redirect()->back()
            ->withInput()
            ->with('error', 'Email atau password salah');
    }

    public function register()
    {
        // Opsional: jika ingin nonaktifkan registrasi sementara (karena admin yang seharusnya buat akun),
        // uncomment baris ini:
        // return redirect()->to('/login')->with('error', 'Registrasi ditutup. Hubungi admin.');

        if ($this->request->getMethod(true) !== 'POST') {
            return view('auth/register');
        }

        $rules = [
            'username' => 'required|min_length[3]|max_length[100]|is_unique[users.username]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'role'     => 'required|in_list[admin,kasir,owner]',  // HANYA 3 role ini
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $model = new User();

        $data = [
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),  // hashing dilakukan di model
            'role'     => $this->request->getPost('role'),
        ];

        if ($model->insert($data)) {
            return redirect()->to('/login')
                ->with('success', 'Registrasi berhasil! Silakan login.');
        }

        return redirect()->back()
            ->with('error', 'Gagal menyimpan data. Coba lagi.')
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
        $role = session()->get('role');

        switch ($role) {
            case 'admin':
                return redirect()->to('/admin/dashboard');
            case 'kasir':
                return redirect()->to('/kasir/dashboard');
            case 'owner':
                return redirect()->to('/owner/dashboard');
            default:
                // Role tidak dikenali → logout & kembali ke login
                session()->destroy();
                return redirect()->to('/login')
                    ->with('error', 'Role akun tidak valid. Silakan hubungi admin.');
        }
    }
}