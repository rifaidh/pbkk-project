<?php

namespace App\Libraries;

use App\Models\CartItemModel;
use App\Models\CartModel;
use CodeIgniter\Database\BaseConnection;
use DomainException;
use Throwable;

class ShopCart
{
    public function __construct(private BaseConnection $db)
    {
    }

    public function items(int $userId): array
    {
        return $this->db->table('cart_items AS ci')
            ->select('ci.id, ci.quantity, p.id AS product_id, p.name, p.price, p.stock, p.status, p.image')
            ->join('carts AS c', 'c.id = ci.cart_id')
            ->join('products AS p', 'p.id = ci.product_id')
            ->where('c.user_id', $userId)->orderBy('p.id')->get()->getResultArray();
    }

    public function mutate(int $userId, string $action, int $id, int $quantity = 0): void
    {
        $this->transaction(function () use ($userId, $action, $id, $quantity) {
            $cartId = $this->lockCart($userId);
            $model = new CartItemModel($this->db);
            $item = $action === 'add'
                ? $model->where('cart_id', $cartId)->where('product_id', $id)->first()
                : $model->where('cart_id', $cartId)->find($id);
            if ($action !== 'add' && !$item) {
                throw new DomainException('Item tidak ada di keranjangmu.');
            }
            if ($action === 'remove') {
                $model->delete($id);
                return;
            }
            $productId = $action === 'add' ? $id : (int) $item['product_id'];
            $product = $this->db->query('SELECT stock, status FROM products WHERE id = ? FOR UPDATE', [$productId])->getRowArray();
            $quantity += $action === 'add' ? (int) ($item['quantity'] ?? 0) : 0;
            if (!$product || $product['status'] !== 'active' || $quantity < 1 || $quantity > (int) $product['stock']) {
                throw new DomainException('Produk tidak tersedia atau jumlah melebihi stok.');
            }
            $data = ['cart_id' => $cartId, 'product_id' => $productId, 'quantity' => $quantity];
            $model->save($item ? $data + ['id' => $item['id']] : $data);
        });
    }

    public function checkout(int $userId, int $addressId, array $address, string $notes): int
    {
        return $this->transaction(function () use ($userId, $addressId, $address, $notes) {
            $cartId = $this->lockCart($userId);
            $items = $this->db->table('cart_items')->where('cart_id', $cartId)->orderBy('product_id')->get()->getResultArray();
            if (!$items) {
                throw new DomainException('Keranjang kosong.');
            }

            $lines = [];
            $subtotal = 0;
            foreach ($items as $item) {
                $product = $this->db->query('SELECT id, name, stock, status, price FROM products WHERE id = ? FOR UPDATE',
                    [$item['product_id']])->getRowArray();
                $quantity = (int) $item['quantity'];
                if (!$product || $product['status'] !== 'active' || $quantity < 1 || $quantity > (int) $product['stock']) {
                    throw new DomainException('Periksa ketersediaan dan stok produk di keranjang.');
                }
                [$whole, $fraction] = array_pad(explode('.', $product['price'], 2), 2, '');
                $price = (int) $whole * 100 + (int) str_pad($fraction, 2, '0');
                if ($price > intdiv(999999999999 - $subtotal, $quantity)) {
                    throw new DomainException('Nilai pesanan melebihi batas transaksi.');
                }
                $lineTotal = $price * $quantity;
                $subtotal += $lineTotal;
                $lines[] = [
                    'product_id' => $product['id'], 'product_name' => $product['name'], 'price' => $product['price'],
                    'quantity' => $quantity, 'subtotal' => $this->decimal($lineTotal),
                ];
                $this->db->table('products')->set('stock', 'stock - ' . $quantity, false)
                    ->where('id', $product['id'])->update();
            }

            $addresses = $this->db->table('addresses');
            if ($addressId > 0) {
                if (!$addresses->where('id', $addressId)->where('user_id', $userId)->get()->getRowArray()) {
                    throw new DomainException('Alamat pengiriman tidak valid.');
                }
            } else {
                $addresses->insert($address + ['user_id' => $userId]);
                $addressId = (int) $this->db->insertID();
            }

            $number = 'SE-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(6)));
            $this->db->table('orders')->insert([
                'user_id' => $userId, 'address_id' => $addressId, 'order_number' => $number,
                'subtotal' => $this->decimal($subtotal), 'shipping_cost' => '0.00', 'total' => $this->decimal($subtotal),
                'order_status' => 'pending_payment', 'stock_reserved' => 1, 'notes' => $notes,
            ]);
            $orderId = (int) $this->db->insertID();
            $this->db->table('order_items')->insertBatch(array_map(static fn ($line) => $line + ['order_id' => $orderId], $lines));
            $this->db->table('payments')->insert(['order_id' => $orderId, 'amount' => $this->decimal($subtotal)]);
            $this->db->table('cart_items')->where('cart_id', $cartId)->delete();
            return $orderId;
        });
    }

    private function lockCart(int $userId): int
    {
        // Lock akun sebelum membaca atau membuat keranjang agar perubahan satu akun berjalan berurutan.
        $this->db->query('SELECT id FROM users WHERE id = ? FOR UPDATE', [$userId]);
        $carts = new CartModel($this->db);
        $cart = $carts->where('user_id', $userId)->orderBy('id')->first();
        if ($cart) {
            return (int) $cart['id'];
        }
        $this->db->table('carts')->insert(['user_id' => $userId]);
        return (int) $this->db->insertID();
    }

    private function decimal(int $cents): string
    {
        return sprintf('%d.%02d', intdiv($cents, 100), $cents % 100);
    }

    private function transaction(callable $work): mixed
    {
        $this->db->transException(true)->transBegin();
        try {
            $result = $work();
            if (!$this->db->transStatus() || !$this->db->transCommit()) {
                throw new \RuntimeException('Transaksi keranjang gagal.');
            }
            return $result;
        } catch (Throwable $error) {
            $this->db->transRollback();
            throw $error;
        }
    }
}
