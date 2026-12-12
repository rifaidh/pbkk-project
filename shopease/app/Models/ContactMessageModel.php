<?php

namespace App\Models;

use CodeIgniter\Model;

class ContactMessageModel extends Model
{
    public const TOPICS = [
        'product' => 'Produk dan stok',
        'order' => 'Pesanan dan pengiriman',
        'payment' => 'Pembayaran',
        'other' => 'Pertanyaan lainnya',
    ];

    protected $table = 'contact_messages';
    protected $allowedFields = ['name', 'email', 'topic', 'order_number', 'message'];
}
