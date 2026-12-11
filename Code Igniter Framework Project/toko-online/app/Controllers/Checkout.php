<?php

namespace App\Controllers;

use App\Libraries\OrderService;
use App\Libraries\ShopCart;
use App\Models\OrderModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use DomainException;
use Throwable;

class Checkout extends BaseController
{
    public function index(): ResponseInterface|string
    {
        $cart = (new ShopCart())->summary();
        if (!$cart['ready']) {
            return redirect()->to(site_url('keranjang'))->with('error', 'Periksa produk dan kuantitas di keranjang sebelum checkout.');
        }

        $key = bin2hex(random_bytes(32));
        session()->set('checkout', ['key' => $key, 'prices' => array_column($cart['items'], 'price', 'id')]);
        return view('shop/checkout', ['title' => 'Checkout', 'key' => $key] + $cart);
    }

    public function place(): ResponseInterface
    {
        $cart = new ShopCart();
        $key = $this->postText('checkout_key');
        $checkout = session('checkout');
        if (!is_array($checkout) || !hash_equals($checkout['key'], $key)) {
            $previous = session('last_checkout');
            if (is_array($previous) && hash_equals($previous['key'], $key)) {
                return redirect()->to(site_url('invoice/' . $previous['invoice']));
            }
            return redirect()->to(site_url('keranjang'))->with('error', 'Buka kembali halaman checkout untuk melanjutkan.');
        }

        $data = [
            'recipient' => $this->postText('recipient'),
            'whatsapp' => preg_replace('/[ ()-]+/', '', $this->postText('whatsapp')),
            'address' => $this->postText('address'),
        ];
        if (!$this->validateData($data, [
            'recipient' => 'required|max_length[100]',
            'whatsapp' => 'required|regex_match[/^\+?[0-9]{8,15}$/]',
            'address' => 'required|min_length[8]|max_length[1000]',
        ])) {
            return redirect()->to(site_url('checkout'))->withInput()
                ->with('error', 'Periksa nama, nomor WhatsApp (8–15 digit), dan alamat lengkap.');
        }

        try {
            $userId = session('role') === 'customer' ? (int) session('user_id') : null;
            $order = (new OrderService())->place($data, $cart->quantities(), $checkout['prices'], $userId, $key);
        } catch (DomainException $error) {
            return redirect()->to(site_url('keranjang'))->with('error', $error->getMessage());
        } catch (Throwable $error) {
            log_message('error', 'Checkout error: {message}', ['message' => $error->getMessage()]);
            return redirect()->to(site_url('checkout'))->withInput()->with('error', 'Pesanan belum dapat diproses. Coba lagi.');
        }

        $invoices = session('invoices') ?? [];
        $invoices[] = $order['invoice'];
        session()->set(['invoices' => $invoices, 'last_checkout' => ['key' => $key, 'invoice' => $order['invoice']]]);
        $cart->clear();

        return redirect()->to(site_url('invoice/' . $order['invoice']))->with('success', 'Pesanan berhasil dibuat.');
    }

    public function invoice(string $invoice): ResponseInterface
    {
        $orders = new OrderModel();
        $order = $orders->where('invoice', $invoice)->first();
        $owned = $order && $order['user_id'] !== null && (int) $order['user_id'] === (int) session('user_id');
        if (!$order || (!$owned && !in_array($order['invoice'], session('invoices') ?? [], true))) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $this->response->noCache()->setBody(view('shop/invoice', [
            'title' => 'Invoice', 'order' => $order, 'items' => $orders->items((int) $order['id']),
        ]));
    }

    public function history(): ResponseInterface
    {
        $orders = new OrderModel();
        return $this->response->noCache()->setBody(view('shop/history', [
            'title' => 'Riwayat pesanan',
            'orders' => $orders->where('user_id', (int) session('user_id'))->orderBy('id', 'DESC')->paginate(12),
            'pager' => $orders->pager,
        ]));
    }
}

