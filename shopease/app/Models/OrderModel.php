<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'orders';
    protected $allowedFields = ['user_id', 'address_id', 'order_number', 'subtotal', 'shipping_cost', 'total', 'order_status', 'notes'];

    public const STATUSES = [
        'pending_payment' => 'Menunggu pembayaran',
        'waiting_verification' => 'Menunggu verifikasi',
        'processing' => 'Diproses',
        'shipped' => 'Dikirim',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    public const SALES = ['processing', 'shipped', 'completed'];

    public function withPayment(): self
    {
        return $this->select('orders.*, payments.payment_status')
            ->join('payments', 'payments.order_id = orders.id', 'left');
    }
}
