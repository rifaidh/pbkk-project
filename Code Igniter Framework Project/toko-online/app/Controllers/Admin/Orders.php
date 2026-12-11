<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\OrderService;
use App\Models\OrderModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use DomainException;
use Throwable;

class Orders extends BaseController
{
    public function index(): ResponseInterface
    {
        $status = $this->queryText('status');
        $orders = new OrderModel();
        if (in_array($status, OrderModel::STATUSES, true)) {
            $orders->where('status', $status);
        }
        return $this->response->noCache()->setBody(view('admin/orders', [
            'title' => 'Pesanan', 'orders' => $orders->orderBy('id', 'DESC')->paginate(15),
            'pager' => $orders->pager, 'status' => $status, 'statuses' => OrderModel::STATUSES,
        ]));
    }

    public function show(int $id): ResponseInterface
    {
        $orders = new OrderModel();
        $order = $orders->find($id);
        if (!$order) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $this->response->noCache()->setBody(view('admin/order', [
            'title' => 'Rincian pesanan', 'order' => $order,
            'items' => $orders->items($id), 'statuses' => OrderModel::STATUSES,
        ]));
    }

    public function update(int $id): ResponseInterface
    {
        $back = redirect()->to(site_url('admin/pesanan/' . $id));
        try {
            (new OrderService())->changeStatus($id, $this->postText('status'));
            return $back->with('success', 'Status pesanan diperbarui.');
        } catch (DomainException $error) {
            return $back->with('error', $error->getMessage());
        } catch (Throwable $error) {
            log_message('error', 'Status update error: {message}', ['message' => $error->getMessage()]);
            return $back->with('error', 'Status belum dapat diperbarui. Coba lagi.');
        }
    }
}

