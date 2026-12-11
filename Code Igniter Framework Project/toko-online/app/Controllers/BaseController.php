<?php

namespace App\Controllers;

use CodeIgniter\Controller;

abstract class BaseController extends Controller
{
    protected $helpers = ['form', 'url', 'text', 'shop'];

    protected function postText(string $name): string
    {
        $value = $this->request->getPost($name);
        return is_string($value) ? trim($value) : '';
    }

    protected function queryText(string $name): string
    {
        $value = $this->request->getGet($name);
        return is_string($value) ? mb_substr(trim($value), 0, 150) : '';
    }
}

