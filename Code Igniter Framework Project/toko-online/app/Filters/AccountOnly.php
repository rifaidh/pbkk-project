<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AccountOnly implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (session('role') !== 'customer') {
            return redirect()->to(site_url('masuk'))->with('error', 'Masuk dengan akun pembeli untuk melihat riwayat pesanan.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}

