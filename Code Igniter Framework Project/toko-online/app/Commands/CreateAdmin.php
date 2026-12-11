<?php

namespace App\Commands;

use App\Models\UserModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class CreateAdmin extends BaseCommand
{
    protected $group = 'Toko';
    protected $name = 'toko:admin';
    protected $description = 'Membuat akun admin dengan kata sandi dari SHOP_ADMIN_PASSWORD.';
    protected $usage = 'toko:admin <email>';

    public function run(array $params)
    {
        $email = strtolower(trim($params[0] ?? ''));
        $password = env('SHOP_ADMIN_PASSWORD');
        if (strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || !is_string($password) || strlen($password) < 12 || strlen($password) > 72) {
            CLI::error('Masukkan email yang valid dan atur SHOP_ADMIN_PASSWORD sepanjang 12–72 byte.');
            return EXIT_ERROR;
        }

        $users = new UserModel();
        if ($users->where('email', $email)->first()) {
            CLI::error('Email ini sudah digunakan.');
            return EXIT_ERROR;
        }

        if (!$users->insert([
            'name' => 'Admin Toko', 'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT), 'role' => 'admin',
        ])) {
            CLI::error('Akun admin gagal dibuat.');
            return EXIT_ERROR;
        }

        CLI::write('Akun admin berhasil dibuat: ' . $email, 'green');
        return EXIT_SUCCESS;
    }
}

