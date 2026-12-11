<?php

namespace App\Libraries;

use App\Models\ProductModel;
use DomainException;

class ShopCart
{
    public const MAX_QUANTITY = 999;

    public function quantities(): array
    {
        return session('cart') ?? [];
    }

    public function count(): int
    {
        return array_sum($this->quantities());
    }

    public function summary(): array
    {
        $quantities = $this->quantities();
        if ($quantities === []) {
            return ['items' => [], 'total' => 0, 'ready' => false];
        }

        $products = array_column((new ProductModel())->whereIn('id', array_keys($quantities))->findAll(), null, 'id');
        $items = [];
        $total = 0;
        $ready = true;
        foreach ($quantities as $id => $quantity) {
            $product = $products[$id];
            $product['quantity'] = $quantity;
            $product['subtotal'] = $quantity * (int) $product['price'];
            $product['available'] = (bool) $product['is_active'] && (int) $product['stock'] >= $quantity;
            $items[] = $product;
            $total += $product['subtotal'];
            $ready = $ready && $product['available'];
        }

        return compact('items', 'total', 'ready');
    }

    public function set(int $id, int $quantity, bool $add = false): void
    {
        $cart = $this->quantities();
        $product = (new ProductModel())->find($id);
        $requested = $quantity + ($add ? ($cart[$id] ?? 0) : 0);
        if (!$product || !$product['is_active'] || $requested < 1 || $requested > min(self::MAX_QUANTITY, (int) $product['stock'])) {
            throw new DomainException('Kuantitas melebihi stok, atau produk sudah tidak tersedia.');
        }

        $cart[$id] = $requested;
        session()->set('cart', $cart);
        session()->remove('checkout');
    }

    public function remove(int $id): void
    {
        $cart = $this->quantities();
        unset($cart[$id]);
        session()->set('cart', $cart);
        session()->remove('checkout');
    }

    public function clear(): void
    {
        session()->remove(['cart', 'checkout']);
    }
}

