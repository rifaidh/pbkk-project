<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminOnly implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (session('role') !== 'admin') {
            return redirect()->to(site_url('admin/masuk'))->with('error', 'Masuk dengan akun admin untuk mengelola toko.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}

