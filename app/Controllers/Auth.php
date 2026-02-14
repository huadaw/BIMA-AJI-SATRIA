<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UserModel;

/**
 * Auth Controller
 * 
 * Controller untuk menangani proses Login dan Logout
 * Menggunakan password_hash dan password_verify untuk keamanan
 */
class Auth extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Tampilkan halaman login
     */
    public function login()
    {
        // Jika sudah login, redirect ke dashboard
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    /**
     * Proses login
     * 
     * POST /auth/proses_login
     * Menggunakan prepared statement (default CI4 Query Builder)
     */
    public function proses_login()
    {
        /**
         * Validasi CSRF protection (otomatis di CI4 jika helper_form dimuat)
         */
        if (!$this->validate([
            'username' => 'required|min_length[3]|max_length[50]',
            'password' => 'required|min_length[1]',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Gunakan verify method dari UserModel
        $user = $this->userModel->verify($username, $password);

        if ($user) {
            // Set session
            session()->set([
                'logged_in' => true,
                'id_user'   => $user['id_user'],
                'username'  => $user['username'],
                'role'      => $user['role'],
            ]);

            return redirect()->to('/dashboard')->with('success', 'Login berhasil!');
        } else {
            return redirect()->back()
                            ->with('error', 'Username atau password salah!')
                            ->withInput();
        }
    }

    /**
     * Logout
     */
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth/login')->with('success', 'Logout berhasil!');
    }
}
