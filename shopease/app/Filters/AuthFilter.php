<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $id = $session->get('user_id');
        $user = $id ? (new UserModel())->find($id) : null;
        if (!$user) {
            $session->remove(['isLoggedIn', 'user_id', 'name', 'email', 'role', 'checkout_token']);
            return redirect()->to(site_url('login'))->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $session->set(['isLoggedIn' => true, 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role']]);
        if ($arguments && !in_array($user['role'], $arguments, true)) {
            return service('response')->setStatusCode(403)->setBody('Kamu tidak memiliki akses ke halaman ini.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
