<?php

namespace App\Controllers;

use App\Libraries\ShopCart;
use DomainException;
use Throwable;

class CheckoutController extends BaseController
{
    public function index()
    {
        $db = db_connect();
        $userId = (int) session('user_id');
        $items = (new ShopCart($db))->items($userId);
        if (!$items) {
            return redirect()->to(site_url('cart'))->with('error', 'Keranjang kosong.');
        }

        $token = session('checkout_token') ?? bin2hex(random_bytes(24));
        session()->set('checkout_token', $token);
        return view('frontend/checkout', [
            'title' => 'Checkout', 'items' => $items, 'token' => $token,
            'addresses' => $db->table('addresses')->where('user_id', $userId)->orderBy('id', 'DESC')->get()->getResultArray(),
        ]);
    }

    public function store()
    {
        $token = $this->request->getPost('checkout_token');
        $expected = session('checkout_token');
        if (!is_string($token) || !$expected || !hash_equals($expected, $token)) {
            return redirect()->to(site_url('orders'))->with('error', 'Form checkout sudah diproses atau berubah. Periksa riwayat atau buka ulang checkout.');
        }

        $addressRules = [
            'recipient_name' => 'required|max_length[100]',
            'phone' => 'required|regex_match[/^[+0-9][0-9 ()+-]{6,24}$/D]',
            'address' => 'required|max_length[500]',
            'city' => 'required|max_length[100]',
            'province' => 'required|max_length[100]',
            'postal_code' => 'required|regex_match[/^[0-9]{5}$/D]',
        ];
        $data = $this->request->getPost(array_merge(array_keys($addressRules), ['address_id', 'notes']));
        $rules = ['address_id' => 'required|is_natural|less_than_equal_to[2147483647]', 'notes' => 'permit_empty|max_length[500]'];
        if ((int) $data['address_id'] === 0) {
            $rules += $addressRules;
        }
        if (!$this->validateData($data, $rules)) {
            return redirect()->to(site_url('checkout'))->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $id = (new ShopCart(db_connect()))->checkout((int) session('user_id'), (int) $data['address_id'],
                array_intersect_key($data, $addressRules), trim((string) $data['notes']));
        } catch (DomainException $error) {
            return redirect()->to(site_url('checkout'))->withInput()->with('error', $error->getMessage());
        } catch (Throwable $error) {
            log_message('error', '{exception}', ['exception' => $error]);
            return redirect()->to(site_url('checkout'))->withInput()->with('error', 'Pesanan gagal dibuat. Silakan coba lagi.');
        }
        session()->remove('checkout_token');
        return redirect()->to(site_url("orders/$id"))->with('success', 'Pesanan berhasil dibuat.');
    }
}
