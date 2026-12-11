<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class Auth extends BaseController
{
    public function index(): string|RedirectResponse
    {
        if (session()->has('user')) {
            return redirect()->to(site_url('/'));
        }

        return view('auth/login');
    }

    public function login(): ResponseInterface
    {
        if (session()->has('user')) {
            return redirect()->to(site_url('/'));
        }

        $email = $this->request->getPost('email');
        $email = is_string($email) ? strtolower(trim($email)) : '';
        $password = $this->request->getPost('password');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150
            || ! is_string($password) || $password === '' || strlen($password) > 4096) {
            return $this->failedLogin($email, 'Masukkan email dan kata sandi yang valid.');
        }

        $throttleKey = 'sisma-login-' . hash('sha256', $this->request->getIPAddress());
        if (! service('throttler')->check($throttleKey, 10, 60)) {
            session()->setFlashdata(['error' => 'Terlalu banyak percobaan. Coba lagi dalam satu menit.', 'email' => $email]);

            return $this->response
                ->setStatusCode(429)
                ->setHeader('Retry-After', '60')
                ->setBody(view('auth/login'));
        }

        $user = (new UserModel())->where('email', $email)->first();
        // Tetap jalankan verifikasi hash saat email tidak ditemukan.
        $hash = $user['password_hash'] ?? '$2y$12$DNbtW7FONh/AJhp0qOZG8OjhFiO/gL4wcOHVlVJyvuzO5RZBf7B12';
        if (! password_verify($password, $hash) || $user === null) {
            return $this->failedLogin($email, 'Email atau kata sandi salah.');
        }

        session()->regenerate(true);
        session()->set('user', [
            'id'    => $user['id'],
            'nama'  => $user['nama'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ]);

        return redirect()->to(site_url('/'));
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();

        return redirect()->to(site_url('login'));
    }

    private function failedLogin(string $email, string $message): RedirectResponse
    {
        return redirect()->to(site_url('login'))->with('error', $message)->with('email', $email);
    }
}
