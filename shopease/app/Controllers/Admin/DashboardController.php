<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $db = db_connect();
        $stats = [
            'Produk' => $db->table('products')->countAllResults(),
            'Pelanggan' => $db->table('users')->where('role', 'customer')->countAllResults(),
            'Pesanan' => $db->table('orders')->countAllResults(),
            'Penjualan' => $db->table('orders')->whereIn('order_status', OrderModel::SALES)->selectSum('total')->get()->getRowArray()['total'],
            'Menunggu pembayaran' => $db->table('orders')->where('order_status', 'pending_payment')->countAllResults(),
            'Menunggu verifikasi' => $db->table('payments')->where('payment_status', 'submitted')->countAllResults(),
        ];
        return view('admin/dashboard', [
            'staff' => true, 'title' => 'Dashboard', 'stats' => $stats,
            'recent' => $db->table('orders')->orderBy('id', 'DESC')->get(8)->getResultArray(),
            'distribution' => $db->table('orders')->select('order_status, COUNT(*) AS count', false)->groupBy('order_status')->get()->getResultArray(),
        ] + $this->salesData(date('Y-m-d', strtotime('-6 days')), date('Y-m-d'), ''));
    }

    public function report()
    {
        $start = (string) ($this->request->getGet('start') ?: date('Y-m-01'));
        $end = (string) ($this->request->getGet('end') ?: date('Y-m-d'));
        $status = (string) $this->request->getGet('status');
        if (!$this->validDate($start) || !$this->validDate($end) || $start > $end) {
            return redirect()->to(site_url('admin/reports'))->with('error', 'Rentang tanggal tidak valid.');
        }
        return view('admin/report', ['staff' => true, 'title' => 'Laporan penjualan', 'start' => $start, 'end' => $end, 'status' => $status]
            + $this->salesData($start, $end, $status));
    }

    public function customers()
    {
        $model = new UserModel();
        return view('admin/customers', [
            'staff' => true, 'title' => 'Pelanggan', 'customers' => $model->select('id, name, email, created_at')->where('role', 'customer')
                ->orderBy('id', 'DESC')->paginate(15), 'pager' => $model->pager,
        ]);
    }

    private function salesData(string $start, string $end, string $status): array
    {
        $db = db_connect();
        $statuses = isset(OrderModel::STATUSES[$status]) ? [$status] : OrderModel::SALES;
        $after = date('Y-m-d', strtotime($end . ' +1 day'));
        $daily = $db->table('orders')->select('DATE(created_at) AS day, COUNT(*) AS count, SUM(total) AS total', false)
            ->whereIn('order_status', $statuses)->where('created_at >=', $start)->where('created_at <', $after)
            ->groupBy('DATE(created_at)', false)->orderBy('day')->get()->getResultArray();
        $top = $db->table('order_items AS i')->select('i.product_name, SUM(i.quantity) AS units', false)
            ->join('orders AS o', 'o.id = i.order_id')->whereIn('o.order_status', $statuses)
            ->where('o.created_at >=', $start)->where('o.created_at <', $after)
            ->groupBy('i.product_name')->orderBy('units', 'DESC')->get(5)->getResultArray();
        return ['daily' => $daily, 'top' => $top];
    }

    private function validDate(string $date): bool
    {
        $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        return $parsed !== false && $parsed->format('Y-m-d') === $date;
    }
}
