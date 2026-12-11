<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = session()->get('user');

        if ($user === null) {
            return redirect()->to(site_url('login'));
        }

        if ($arguments !== null && ! in_array($user['role'], $arguments, true)) {
            return service('response')->setStatusCode(403)->setBody(view('auth/forbidden', ['title' => 'Akses ditolak']));
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
