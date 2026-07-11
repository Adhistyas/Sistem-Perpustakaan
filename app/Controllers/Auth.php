<?php

namespace App\Controllers;

class Auth extends BaseController
{
    private const DEMO_USERNAME = 'pemrograman';
    private const DEMO_PASSWORD = 'unsia';

    public function login()
    {
        if (session()->get('loggedIn')) {
            return redirect()->to('/buku');
        }

        $data['title'] = 'Login';

        return view('auth/login', $data);
    }

    public function authenticate()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        if ($username === self::DEMO_USERNAME && $password === self::DEMO_PASSWORD) {
            session()->set([
                'loggedIn' => true,
                'username' => $username,
            ]);

            return redirect()->to('/buku')->with('sukses', "Login berhasil. Selamat datang, Bpk. Andi Asvin M. Suradi, S.Kom., M.T.");
        }

        return redirect()->to('/login')->with('gagal', 'Username atau password salah. Coba lagi.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')->with('sukses', 'Anda berhasil logout.');
    }
}
