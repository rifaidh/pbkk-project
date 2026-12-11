<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    public const STATUSES = ['Pending', 'Processing', 'Completed', 'Cancelled'];

    protected $table = 'orders';

    public function items(int $orderId): array
    {
        return $this->db->table('order_items')->where('order_id', $orderId)->orderBy('id')->get()->getResultArray();
    }
}

