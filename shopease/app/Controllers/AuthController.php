<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

class AuthController extends BaseController
{
    public function login()
    {
        return view('auth/login', ['title' => 'Masuk']);
    }

    public function register()
    {
        return view('auth/register', ['title' => 'Daftar']);
    }

    public function store()
    {
        $data = $this->request->getPost(['name', 'email', 'phone', 'address', 'password', 'password_confirm']);
        foreach (['name', 'email', 'phone', 'address'] as $field) {
            if (is_string($data[$field])) {
                $data[$field] = trim($data[$field]);
            }
        }
        if (is_string($data['email'])) {
            $data['email'] = strtolower($data['email']);
        }
        $values = array_filter(array_diff_key($data, ['password' => true, 'password_confirm' => true]), 'is_string');
        $register = redirect()->to(site_url('register'));

        $valid = $this->validateData($data, [
            'name' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|max_length[100]|is_unique[users.email]',
            'phone' => 'permit_empty|max_length[20]',
            'address' => 'permit_empty|max_length[500]',
            'password' => 'required|min_length[8]|max_length[72]',
            'password_confirm' => 'required|matches[password]',
        ], [
            'name' => [
                'required' => 'Nama wajib diisi.',
                'min_length' => 'Nama minimal 3 karakter.',
                'max_length' => 'Nama maksimal 100 karakter.',
            ],
            'email' => [
                'required' => 'Email wajib diisi.',
                'valid_email' => 'Format email tidak valid.',
                'max_length' => 'Email maksimal 100 karakter.',
                'is_unique' => 'Email sudah terdaftar.',
            ],
            'phone' => ['max_length' => 'Nomor telepon maksimal 20 karakter.'],
            'address' => ['max_length' => 'Alamat maksimal 500 karakter.'],
            'password' => [
                'required' => 'Password wajib diisi.',
                'min_length' => 'Password minimal 8 karakter.',
                'max_length' => 'Password maksimal 72 karakter.',
            ],
            'password_confirm' => [
                'required' => 'Konfirmasi password wajib diisi.',
                'matches' => 'Konfirmasi password tidak sama.',
            ],
        ]);
        if (!$valid) {
            return $register->with('form', $values)->with('errors', $this->validator->getErrors());
        }
        if (strlen($data['password']) > 72 || str_contains($data['password'], "\0")) {
            return $register->with('form', $values)->with('error', 'Gunakan password hingga 72 byte tanpa karakter kontrol NUL.');
        }

        $db = db_connect();
        try {
            $id = (new UserModel($db))->insert([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] === '' ? null : $data['phone'],
                'address' => $data['address'] === '' ? null : $data['address'],
                'password' => password_hash($data['password'], PASSWORD_DEFAULT),
                'role' => 'customer',
            ]);
        } catch (DatabaseException $error) {
            if ((int) $error->getCode() !== 1062) {
                throw $error;
            }
            return $register->with('form', $values)->with('error', 'Email sudah terdaftar.');
        }
        if ($id === false) {
            $message = (int) $db->error()['code'] === 1062 ? 'Email sudah terdaftar.' : 'Akun gagal dibuat. Silakan coba lagi.';
            return $register->with('form', $values)->with('error', $message);
        }

        return redirect()->to(site_url('login'))->with('success', 'Akun berhasil dibuat. Silakan masuk.');
    }

    public function authenticate()
    {
        $email = $this->request->getPost('email');
        $email = is_string($email) ? strtolower(trim($email)) : '';
        $password = $this->request->getPost('password');
        $login = redirect()->to(site_url('login'));
        if (!$this->validateData(['email' => $email, 'password' => $password], [
            'email' => 'required|valid_email|max_length[100]',
            'password' => 'required|max_length[72]',
        ])) {
            return $login->with('form', ['email' => $email])->with('error', 'Isi email yang valid dan password.');
        }

        $throttle = service('throttler');
        $key = 'login-' . hash('sha256', $this->request->getIPAddress());
        if (!$throttle->check($key, 12, 60)) {
            return $login->with('error', 'Terlalu banyak percobaan. Coba lagi sebentar.');
        }
        $user = (new UserModel())->where('email', $email)->first();
        $hash = $user['password'] ?? '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
        if (strlen($password) > 72 || str_contains($password, "\0") || !password_verify($password, $hash) || !$user) {
            return $login->with('form', ['email' => $email])->with('error', 'Email atau password tidak sesuai.');
        }

        $session = session();
        $session->regenerate(true);
        $session->remove('checkout_token');
        $session->set([
            'isLoggedIn' => true,
            'user_id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ]);

        $destination = ['admin' => 'admin', 'operator' => 'operator'];
        return redirect()->to(site_url($destination[$user['role']] ?? '/'));
    }

    public function logout()
    {
        $session = session();
        session_unset();
        // Ganti sesi yang sudah kosong agar pesan logout dapat disimpan di sesi tamu.
        $session->regenerate(true);

        return redirect()->to(site_url('login'))->with('success', 'Kamu berhasil keluar.');
    }
}
