<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/');
        }

        $data = ['title' => 'Login'];

        if ($this->request->getMethod() === 'post') {
            $email = $this->request->getPost('email');
            $password = $this->request->getPost('password');

            $user = $this->userModel->verifyPassword($email, $password);

            if ($user) {
                session()->set([
                    'user_id' => $user['id'],
                    'user_nama' => $user['nama'],
                    'user_email' => $user['email'],
                    'user_role' => $user['role'],
                    'logged_in' => true,
                ]);

                if ($user['role'] === 'admin') {
                    return redirect()->to('/admin');
                } elseif ($user['role'] === 'petugas') {
                    return redirect()->to('/loket');
                }
                return redirect()->to('/');
            }

            return redirect()->back()->with('error', 'Email atau password salah');
        }

        return view('auth/login', $data);
    }

    public function register()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/');
        }

        $data = ['title' => 'Register'];

        if ($this->request->getMethod() === 'post') {
            $nama = $this->request->getPost('nama');
            $email = $this->request->getPost('email');
            $password = $this->request->getPost('password');
            $password_confirm = $this->request->getPost('password_confirm');

            if ($password !== $password_confirm) {
                return redirect()->back()->with('error', 'Konfirmasi password tidak cocok')->withInput();
            }

            // Check if email exists
            $existing = $this->userModel->where('email', $email)->first();
            if ($existing) {
                return redirect()->back()->with('error', 'Email sudah terdaftar')->withInput();
            }

            $userData = [
                'nama' => $nama,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'role' => 'user',
            ];

            if ($this->userModel->insert($userData)) {
                return redirect()->to('/auth/login')->with('success', 'Registrasi berhasil! Silakan login.');
            }

            return redirect()->back()->with('error', 'Gagal melakukan registrasi')->withInput();
        }

        return view('auth/register', $data);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', 'Anda telah logout');
    }
}
