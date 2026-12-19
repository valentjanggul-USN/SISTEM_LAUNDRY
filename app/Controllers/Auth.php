<?php

namespace App\Controllers;

class Auth extends BaseController
{
    private function adminCount(): int
    {
        return (int) db_connect()->table('users')->countAllResults();
    }

    public function index()
    {
        if (session()->get('logged_in') === true) {
            return redirect()->to(site_url('dashboard'));
        }
        return redirect()->to(site_url($this->adminCount() > 0 ? 'login' : 'setup'));
    }

    public function login()
    {
        if ($this->adminCount() < 1) {
            return redirect()->to(site_url('setup'));
        }
        if (session()->get('logged_in') === true) {
            return redirect()->to(site_url('dashboard'));
        }
        return view('auth/login', ['pageTitle' => 'Login Administrator']);
    }

    public function attemptLogin()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        if ($username === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Username dan password wajib diisi.');
        }

        $user = db_connect()->table('users')->where('username', $username)->get()->getRowArray();
        if (! $user || ! password_verify($password, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau password tidak sesuai.');
        }

        session()->regenerate();
        session()->set([
            'logged_in' => true,
            'user_id'   => (int) $user['id_user'],
            'username'  => $user['username'],
        ]);

        return redirect()->to(site_url('dashboard'))->with('success', 'Selamat datang, ' . $user['username'] . '.');
    }

    public function setup()
    {
        if ($this->adminCount() > 0) {
            return redirect()->to(site_url('login'));
        }
        return view('auth/setup', ['pageTitle' => 'Buat Akun Administrator']);
    }

    public function createAdmin()
    {
        if ($this->adminCount() > 0) {
            return redirect()->to(site_url('login'))->with('error', 'Akun administrator sudah dibuat. Silakan login.');
        }

        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');
        $confirm  = (string) $this->request->getPost('password_confirm');

        if (mb_strlen($username) < 4 || mb_strlen($username) > 50) {
            return redirect()->back()->withInput()->with('error', 'Username harus terdiri dari 4–50 karakter.');
        }
        if (strlen($password) < 8) {
            return redirect()->back()->withInput()->with('error', 'Password minimal 8 karakter.');
        }
        if ($password !== $confirm) {
            return redirect()->back()->withInput()->with('error', 'Konfirmasi password tidak sama.');
        }

        try {
            db_connect()->table('users')->insert([
                'username'      => $username,
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ]);
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Akun gagal dibuat. Pastikan username belum digunakan.');
        }

        return redirect()->to(site_url('login'))->with('success', 'Akun administrator berhasil dibuat. Silakan login.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(site_url('login'))->with('success', 'Kamu berhasil keluar dari sistem.');
    }
}
