<?php

namespace App\Libraries;

use App\Models\OrderModel;
use CodeIgniter\Database\BaseConnection;
use DomainException;
use RuntimeException;
use Throwable;

class OrderService
{
    private BaseConnection $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    public function place(array $recipient, array $cart, array $prices, ?int $userId, string $key): array
    {
        $orders = new OrderModel($this->db);
        if ($existing = $orders->where('checkout_key', $key)->first()) {
            return $existing;
        }
        if ($cart === []) {
            throw new DomainException('Keranjang masih kosong.');
        }

        ksort($cart, SORT_NUMERIC);
        for ($attempt = 0; $attempt < 3; $attempt++) {
            try {
                return $this->transaction(function () use ($recipient, $cart, $prices, $userId, $key): array {
                    $items = [];
                    $total = 0;
                    foreach ($cart as $id => $quantity) {
                        $product = $this->db->query('SELECT * FROM products WHERE id = ? FOR UPDATE', [$id])->getRowArray();
                        if (!$product || !$product['is_active'] || (int) $product['stock'] < $quantity) {
                            throw new DomainException('Stok produk berubah. Silakan sesuaikan keranjangmu.');
                        }
                        if ((int) $product['price'] !== (int) ($prices[$id] ?? 0)) {
                            throw new DomainException('Harga produk berubah. Cek total terbaru di keranjang sebelum melanjutkan.');
                        }

                        $this->reserve((int) $id, $quantity);
                        $items[] = [
                            'product_id' => $id, 'product_name' => $product['name'],
                            'unit_price' => $product['price'], 'quantity' => $quantity,
                        ];
                        $total += (int) $product['price'] * $quantity;
                    }

                    $suffix = strtoupper(str_pad(base_convert((string) random_int(0, 60466175), 10, 36), 5, '0', STR_PAD_LEFT));
                    $order = $recipient + [
                        'invoice' => 'INV-' . date('Ymd') . '-' . $suffix, 'checkout_key' => $key,
                        'user_id' => $userId, 'total' => $total, 'status' => 'Pending', 'created_at' => date('Y-m-d H:i:s'),
                    ];
                    $this->check($this->db->table('orders')->insert($order));
                    $order['id'] = (int) $this->db->insertID();
                    foreach ($items as $item) {
                        $this->check($this->db->table('order_items')->insert($item + ['order_id' => $order['id']]));
                    }
                    return $order;
                });
            } catch (Throwable $error) {
                if (!in_array((int) $error->getCode(), [1062, 1205, 1213], true)) {
                    throw $error;
                }
                if ($existing = $orders->where('checkout_key', $key)->first()) {
                    return $existing;
                }
            }
        }
        throw new RuntimeException('Order retries exhausted.');
    }

    public function changeStatus(int $id, string $status): void
    {
        if (!in_array($status, OrderModel::STATUSES, true)) {
            throw new DomainException('Status pesanan tidak valid.');
        }

        $this->transaction(function () use ($id, $status): void {
            $order = $this->db->query('SELECT status FROM orders WHERE id = ? FOR UPDATE', [$id])->getRowArray();
            if (!$order) {
                throw new DomainException('Pesanan tidak ditemukan.');
            }
            $previous = $order['status'];
            if ($previous === $status) {
                return;
            }
            if ($previous === 'Cancelled' || $status === 'Cancelled') {
                $items = $this->db->table('order_items')->where('order_id', $id)->orderBy('product_id')->get()->getResultArray();
                foreach ($items as $item) {
                    $quantity = (int) $item['quantity'];
                    $productId = (int) $item['product_id'];
                    if ($status === 'Cancelled') {
                        $this->check($this->db->query('UPDATE products SET stock = stock + ?, version = version + 1 WHERE id = ?', [$quantity, $productId]));
                    } else {
                        $this->reserve($productId, $quantity);
                    }
                }
            }
            $this->check($this->db->table('orders')->where('id', $id)->update(['status' => $status]));
        });
    }

    private function reserve(int $id, int $quantity): void
    {
        $this->check($this->db->query(
            'UPDATE products SET stock = stock - ?, version = version + 1 WHERE id = ? AND stock >= ? AND is_active = 1',
            [$quantity, $id, $quantity]
        ));
        if ($this->db->affectedRows() !== 1) {
            throw new DomainException('Stok produk tidak cukup atau produk sudah diarsipkan.');
        }
    }

    private function transaction(callable $operation): mixed
    {
        $this->check($this->db->transBegin());
        try {
            $result = $operation();
            $this->check($this->db->transStatus());
            $this->check($this->db->transCommit());
            return $result;
        } catch (Throwable $error) {
            $this->db->transRollback();
            $this->db->resetTransStatus();
            throw $error;
        }
    }

    private function check(bool $succeeded): void
    {
        if (!$succeeded) {
            $error = $this->db->error();
            throw new RuntimeException($error['message'] ?: 'Database operation failed.', (int) $error['code']);
        }
    }
}

