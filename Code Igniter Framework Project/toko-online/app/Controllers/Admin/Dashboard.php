<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\ProductModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $orders = new OrderModel();
        return view('admin/dashboard', [
            'title' => 'Ringkasan toko',
            'revenue' => $orders->selectSum('total')->where('status', 'Completed')->first()['total'] ?? 0,
            'orderCount' => $orders->countAllResults(),
            'productCount' => (new ProductModel())->where('is_active', 1)->countAllResults(),
            'recent' => $orders->orderBy('id', 'DESC')->findAll(6),
        ]);
    }
}

