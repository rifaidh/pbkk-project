<?php

namespace App\Controllers;

use App\Libraries\ShopCart;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;
use DomainException;

class Cart extends BaseController
{
    public function index(): string
    {
        return view('shop/cart', ['title' => 'Keranjang'] + (new ShopCart())->summary());
    }

    public function add(int $id): ResponseInterface
    {
        $cart = new ShopCart();
        $quantity = $this->request->getPost('quantity') === null ? '1' : $this->postText('quantity');
        try {
            $this->changeQuantity($cart, $id, $quantity, true);
            $message = 'Produk ditambahkan ke keranjang.';
        } catch (DomainException $error) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(422)->setJSON(['message' => $error->getMessage()]);
            }
            return redirect()->to(site_url('keranjang'))->with('error', $error->getMessage());
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['count' => $cart->count(), 'message' => $message]);
        }
        return redirect()->to(site_url('keranjang'))->with('success', $message);
    }

    public function update(int $id): RedirectResponse
    {
        try {
            $this->changeQuantity(new ShopCart(), $id, $this->postText('quantity'));
            return redirect()->to(site_url('keranjang'))->with('success', 'Kuantitas diperbarui.');
        } catch (DomainException $error) {
            return redirect()->to(site_url('keranjang'))->with('error', $error->getMessage());
        }
    }

    public function remove(int $id): RedirectResponse
    {
        (new ShopCart())->remove($id);
        return redirect()->to(site_url('keranjang'))->with('success', 'Produk dihapus dari keranjang.');
    }

    public function clear(): RedirectResponse
    {
        (new ShopCart())->clear();
        return redirect()->to(site_url('keranjang'))->with('success', 'Keranjang dikosongkan.');
    }

    private function changeQuantity(ShopCart $cart, int $id, string $quantity, bool $add = false): void
    {
        if (!ctype_digit($quantity) || (int) $quantity < 1 || (int) $quantity > ShopCart::MAX_QUANTITY) {
            throw new DomainException('Masukkan kuantitas antara 1 dan 999.');
        }
        $cart->set($id, (int) $quantity, $add);
    }
}

