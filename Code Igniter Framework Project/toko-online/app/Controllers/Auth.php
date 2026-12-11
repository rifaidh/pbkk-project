<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

class Auth extends BaseController
{
    public function login(string $area = 'shop'): ResponseInterface|string
    {
        if (session('role') === ($area === 'admin' ? 'admin' : 'customer')) {
            return redirect()->to(site_url($area === 'admin' ? 'admin' : 'pesanan'));
        }
        return view('shop/auth', ['title' => $area === 'admin' ? 'Masuk admin' : 'Masuk', 'mode' => $area]);
    }

    public function authenticate(string $area = 'shop'): ResponseInterface
    {
        $admin = $area === 'admin';
        $path = $admin ? 'admin/masuk' : 'masuk';
        $email = strtolower($this->postText('email'));
        $password = $this->request->getPost('password');
        $key = 'login-' . hash('sha256', $this->request->getIPAddress());
        if (!service('throttler')->check($key, 15, 60)) {
            return redirect()->to(site_url($path))->with('error', 'Terlalu banyak percobaan. Coba lagi sebentar.');
        }

        $user = filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($email) <= 190
            ? (new UserModel())->where('email', $email)->first()
            : null;
        if (!$user || $user['role'] !== ($admin ? 'admin' : 'customer') || !is_string($password)
            || strlen($password) > 72 || !password_verify($password, $user['password_hash'])) {
            return redirect()->to(site_url($path))->with('email', $email)->with('error', 'Email atau kata sandi tidak sesuai.');
        }

        $this->startSession($user);
        return redirect()->to(site_url($admin ? 'admin' : '/'));
    }

    public function register(): ResponseInterface|string
    {
        if (session('role') === 'customer') {
            return redirect()->to(site_url('pesanan'));
        }
        return view('shop/auth', ['title' => 'Daftar akun', 'mode' => 'register']);
    }

    public function create(): ResponseInterface
    {
        $name = $this->postText('name');
        $email = strtolower($this->postText('email'));
        $password = $this->request->getPost('password');
        $back = static fn () => redirect()->to(site_url('daftar'))->with('email', $email)->with('name', $name);
        if (!$this->validateData(compact('name', 'email'), [
            'name' => 'required|max_length[100]', 'email' => 'required|valid_email|max_length[190]',
        ]) || !is_string($password) || strlen($password) < 8 || strlen($password) > 72 || str_contains($password, "\0")) {
            return $back()->with('error', 'Isi nama, email yang valid, dan kata sandi antara 8 hingga 72 byte.');
        }

        $users = new UserModel();
        try {
            $id = $users->insert([
                'name' => $name, 'email' => $email, 'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                'role' => 'customer',
            ]);
            if (!$id) {
                return $back()->with('error', 'Pendaftaran tidak berhasil. Gunakan email lain atau coba lagi.');
            }
        } catch (Throwable $error) {
            if ((int) $error->getCode() !== 1062) {
                log_message('error', 'Account creation error: {message}', ['message' => $error->getMessage()]);
            }
            return $back()->with('error', 'Pendaftaran tidak berhasil. Gunakan email lain atau coba lagi.');
        }

        $this->startSession(['id' => $id, 'name' => $name, 'role' => 'customer']);
        return redirect()->to(site_url('/'))->with('success', 'Akun pembeli berhasil dibuat.');
    }

    public function logout(): ResponseInterface
    {
        $admin = session('role') === 'admin';
        session()->destroy();
        return redirect()->to(site_url($admin ? 'admin/masuk' : '/'));
    }

    private function startSession(array $user): void
    {
        if (session('user_id') !== null && (int) session('user_id') !== (int) $user['id']) {
            session()->remove(['invoices', 'last_checkout', 'checkout']);
        }
        session()->regenerate(true);
        session()->set(['user_id' => (int) $user['id'], 'user_name' => $user['name'], 'role' => $user['role']]);
    }
}

