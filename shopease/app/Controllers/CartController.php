<?php

namespace App\Controllers;

use App\Libraries\ShopCart;
use DomainException;

class CartController extends BaseController
{
    public function index()
    {
        $items = (new ShopCart(db_connect()))->items((int) session('user_id'));
        return view('frontend/cart', ['title' => 'Keranjang', 'items' => $items]);
    }

    public function add()
    {
        $productId = $this->request->getPost('product_id');
        if (filter_var($productId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
            return redirect()->to(site_url('catalog'))->with('error', 'Produk tidak valid.');
        }
        return $this->mutate('add', (int) $productId);
    }

    public function update(int $id)
    {
        return $this->mutate('update', $id);
    }

    public function remove(int $id)
    {
        return $this->mutate('remove', $id);
    }

    private function mutate(string $action, int $id)
    {
        $quantity = filter_var($this->request->getPost('quantity'), FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
        if ($action !== 'remove' && $quantity === false) {
            return redirect()->to(site_url('cart'))->with('error', 'Jumlah harus berupa bilangan bulat positif.');
        }
        try {
            (new ShopCart(db_connect()))->mutate((int) session('user_id'), $action, $id, (int) $quantity);
        } catch (DomainException $error) {
            return redirect()->to(site_url('cart'))->with('error', $error->getMessage());
        }
        session()->remove('checkout_token');
        return redirect()->to(site_url('cart'))->with('success', 'Keranjang diperbarui.');
    }
}
