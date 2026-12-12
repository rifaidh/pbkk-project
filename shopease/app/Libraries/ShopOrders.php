<?php

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Exceptions\PageNotFoundException;
use DomainException;
use Throwable;

class ShopOrders
{
    public function __construct(private BaseConnection $db)
    {
    }

    public function order(int $id, ?int $ownerId = null): array
    {
        $orders = $this->db->table('orders')->select('orders.*, users.name AS customer_name')
            ->join('users', 'users.id = orders.user_id')->where('orders.id', $id);
        if ($ownerId !== null) {
            $orders->where('orders.user_id', $ownerId);
        }
        return $orders->get()->getRowArray() ?? throw PageNotFoundException::forPageNotFound();
    }

    public function payment(int $id): ?array
    {
        return $this->db->table('payments')->where('order_id', $id)->get()->getRowArray();
    }

    public function details(int $id, ?int $ownerId = null): array
    {
        $order = $this->order($id, $ownerId);
        return [
            'title' => $order['order_number'], 'order' => $order,
            'address' => $order['address_id'] ? $this->db->table('addresses')->where('id', $order['address_id'])->get()->getRowArray() : null,
            'payment' => $this->payment($id),
            'items' => $this->db->table('order_items')->where('order_id', $id)->get()->getResultArray(),
            'shipment' => $this->db->table('shipments')->where('order_id', $id)->get()->getRowArray(),
        ];
    }

    public function submitProof(int $id, int $ownerId, string $name): ?string
    {
        return $this->transition($id, function (array $order) use ($id, $ownerId, $name) {
            if ((int) $order['user_id'] !== $ownerId) {
                throw PageNotFoundException::forPageNotFound();
            }
            $payment = $this->payment($id);
            if ($order['order_status'] !== 'pending_payment'
                || !in_array($payment['payment_status'] ?? 'unpaid', ['unpaid', 'rejected'], true)) {
                throw new DomainException('Pesanan ini tidak sedang menunggu pembayaran.');
            }
            $data = ['proof_file' => $name, 'payment_status' => 'submitted', 'verified_by' => null, 'verified_at' => null];
            $payments = $this->db->table('payments');
            if ($payment) {
                $payments->where('id', $payment['id'])->update($data);
            } else {
                $payments->insert($data + ['order_id' => $id, 'amount' => $order['total']]);
            }
            $this->updateStatus($id, 'waiting_verification');
            return $payment['proof_file'] ?? null;
        });
    }

    public function verify(int $id, int $adminId, bool $approved): void
    {
        $this->transition($id, function (array $order) use ($id, $adminId, $approved) {
            $payment = $this->payment($id);
            if ($order['order_status'] !== 'waiting_verification' || ($payment['payment_status'] ?? null) !== 'submitted') {
                throw new DomainException('Bukti pembayaran sudah ditangani atau belum diunggah.');
            }
            $this->db->table('payments')->where('id', $payment['id'])->update([
                'payment_status' => $approved ? 'verified' : 'rejected', 'verified_by' => $adminId, 'verified_at' => date('Y-m-d H:i:s'),
            ]);
            $this->updateStatus($id, $approved ? 'processing' : 'pending_payment');
        });
    }

    public function cancel(int $id, int $ownerId): void
    {
        $this->transition($id, function (array $order) use ($id, $ownerId) {
            if ((int) $order['user_id'] !== $ownerId) {
                throw PageNotFoundException::forPageNotFound();
            }
            $payment = $this->payment($id);
            if ($order['order_status'] !== 'pending_payment'
                || !in_array($payment['payment_status'] ?? 'unpaid', ['unpaid', 'rejected'], true)) {
                throw new DomainException('Pesanan ini tidak dapat dibatalkan.');
            }
            if ((int) $order['stock_reserved'] === 1) {
                $items = $this->db->table('order_items')->where('order_id', $id)->orderBy('product_id')->get()->getResultArray();
                foreach ($items as $item) {
                    $this->db->table('products')->where('id', $item['product_id'])->increment('stock', (int) $item['quantity']);
                }
            }
            $this->updateStatus($id, 'cancelled');
        });
    }

    public function shipment(int $id, int $staffId, string $action, array $shipment): void
    {
        $this->transition($id, function (array $order) use ($id, $staffId, $action, $shipment) {
            $time = date('Y-m-d H:i:s');
            $builder = $this->db->table('shipments');
            $current = $builder->where('order_id', $id)->get()->getRowArray();
            if ($action === 'ship' && $order['order_status'] === 'processing' && !$current) {
                $builder->insert($shipment + [
                    'order_id' => $id, 'updated_by' => $staffId, 'shipment_status' => 'shipped', 'shipped_at' => $time,
                ]);
                $this->updateStatus($id, 'shipped');
                return;
            }
            if ($action === 'deliver' && $order['order_status'] === 'shipped' && $current) {
                $builder->where('order_id', $id)->update([
                    'shipment_status' => 'delivered', 'delivered_at' => $time, 'updated_by' => $staffId,
                ]);
                $this->updateStatus($id, 'completed');
                return;
            }
            throw new DomainException('Perubahan pengiriman tidak sesuai dengan status pesanan.');
        });
    }

    private function updateStatus(int $id, string $status): void
    {
        $this->db->table('orders')->where('id', $id)->update(['order_status' => $status]);
    }

    private function transition(int $id, callable $change): mixed
    {
        $this->db->transException(true)->transBegin();
        try {
            $order = $this->db->query('SELECT * FROM orders WHERE id = ? FOR UPDATE', [$id])->getRowArray()
                ?? throw PageNotFoundException::forPageNotFound();
            $result = $change($order);
            if (!$this->db->transStatus() || !$this->db->transCommit()) {
                throw new \RuntimeException('Transaksi pesanan gagal.');
            }
            return $result;
        } catch (Throwable $error) {
            $this->db->transRollback();
            throw $error;
        }
    }
}
