<?php

namespace App\Controllers;

use App\Libraries\ImageUpload;
use App\Libraries\ShopOrders;
use App\Models\OrderModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use DomainException;
use Throwable;

class OrderController extends BaseController
{
    public function index()
    {
        $model = (new OrderModel())->withPayment()->where('orders.user_id', session('user_id'));
        return view('frontend/orders', [
            'title' => 'Pesanan saya', 'orders' => $model->orderBy('orders.id', 'DESC')->paginate(12),
            'pager' => $model->pager, 'staff' => false,
        ]);
    }

    public function detail(int $id)
    {
        return view('frontend/order', (new ShopOrders(db_connect()))->details($id, (int) session('user_id')) + ['staff' => false]);
    }

    public function upload(int $id)
    {
        $orders = new ShopOrders(db_connect());
        $userId = (int) session('user_id');
        $orders->order($id, $userId);
        $upload = new ImageUpload();
        $directory = WRITEPATH . 'payments/';
        $name = null;
        try {
            $name = $upload->store($this->request->getFile('proof'), $directory);
            $previous = $orders->submitProof($id, $userId, $name);
        } catch (DomainException $error) {
            $upload->remove($directory, $name);
            return redirect()->to(site_url("orders/$id"))->with('error', $error->getMessage());
        } catch (Throwable $error) {
            $upload->remove($directory, $name);
            log_message('error', '{exception}', ['exception' => $error]);
            return redirect()->to(site_url("orders/$id"))->with('error', 'Bukti pembayaran gagal disimpan.');
        }
        $upload->remove($directory, $previous);
        return redirect()->to(site_url("orders/$id"))->with('success', 'Bukti pembayaran dikirim untuk verifikasi.');
    }

    public function proof(int $id)
    {
        $orders = new ShopOrders(db_connect());
        $isAdmin = session('role') === 'admin';
        $orders->order($id, $isAdmin ? null : (int) session('user_id'));
        $name = $orders->payment($id)['proof_file'] ?? '';
        $path = WRITEPATH . 'payments/' . $name;
        if (!preg_match('/\A[a-f0-9]{32}\.(jpg|png|webp)\z/', $name) || !is_file($path)) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $this->response->download($path, null, true)->setFileName('bukti-' . $id . '.' . pathinfo($name, PATHINFO_EXTENSION));
    }

    public function cancel(int $id)
    {
        try {
            (new ShopOrders(db_connect()))->cancel($id, (int) session('user_id'));
        } catch (DomainException $error) {
            return redirect()->to(site_url("orders/$id"))->with('error', $error->getMessage());
        }
        return redirect()->to(site_url("orders/$id"))->with('success', 'Pesanan dibatalkan.');
    }
}
