<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\ShopOrders;
use App\Models\OrderModel;
use DomainException;

class OrderController extends BaseController
{
    public function index()
    {
        $model = (new OrderModel())->withPayment()->select('users.name AS customer_name')
            ->join('users', 'users.id = orders.user_id');
        $status = (string) $this->request->getGet('status');
        $search = trim(mb_substr((string) $this->request->getGet('q'), 0, 50));
        if (isset(OrderModel::STATUSES[$status])) {
            $model->where('orders.order_status', $status);
        }
        if ($search !== '') {
            $model->like('orders.order_number', $search);
        }
        return view('frontend/orders', [
            'title' => 'Pesanan', 'orders' => $model->orderBy('orders.id', 'DESC')->paginate(15),
            'pager' => $model->pager, 'staff' => true, 'status' => $status, 'search' => $search,
        ]);
    }

    public function detail(int $id)
    {
        return view('frontend/order', (new ShopOrders(db_connect()))->details($id) + ['staff' => true]);
    }

    public function verify(int $id)
    {
        $decision = $this->request->getPost('decision');
        if (!in_array($decision, ['approve', 'reject'], true)) {
            return redirect()->to(site_url("admin/orders/$id"))->with('error', 'Keputusan tidak valid.');
        }
        try {
            (new ShopOrders(db_connect()))->verify($id, (int) session('user_id'), $decision === 'approve');
        } catch (DomainException $error) {
            return redirect()->to(site_url("admin/orders/$id"))->with('error', $error->getMessage());
        }
        return redirect()->to(site_url("admin/orders/$id"))->with('success', 'Hasil verifikasi disimpan.');
    }

    public function shipment(int $id)
    {
        $action = $this->request->getPost('action');
        $shipment = [];
        if ($action === 'ship') {
            $shipment = [
                'courier' => trim((string) $this->request->getPost('courier')),
                'tracking_number' => trim((string) $this->request->getPost('tracking_number')),
            ];
            if (!$this->validateData($shipment, ['courier' => 'required|max_length[100]', 'tracking_number' => 'required|max_length[100]'])) {
                return redirect()->to(site_url("admin/orders/$id"))->withInput()->with('errors', $this->validator->getErrors());
            }
        }
        if (!in_array($action, ['ship', 'deliver'], true)) {
            return redirect()->to(site_url("admin/orders/$id"))->with('error', 'Aksi pengiriman tidak valid.');
        }
        try {
            (new ShopOrders(db_connect()))->shipment($id, (int) session('user_id'), $action, $shipment);
        } catch (DomainException $error) {
            return redirect()->to(site_url("admin/orders/$id"))->with('error', $error->getMessage());
        }
        return redirect()->to(site_url("admin/orders/$id"))->with('success', 'Status pengiriman diperbarui.');
    }
}
