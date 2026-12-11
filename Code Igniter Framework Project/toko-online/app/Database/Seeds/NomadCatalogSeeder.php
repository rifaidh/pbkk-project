<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use RuntimeException;
use Throwable;

class NomadCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Tas & Ransel', 'slug' => 'tas'],
            ['name' => 'Botol Minum', 'slug' => 'botol'],
            ['name' => 'Aksesori', 'slug' => 'aksesori'],
        ];

        if (!$this->db->transBegin()) {
            throw new RuntimeException('Transaksi katalog contoh NOMAD gagal dimulai.');
        }
        try {
            $this->db->table('categories')->ignore(true)->insertBatch($categories);
            $categoryRows = $this->db->table('categories')
                ->select('id, slug')
                ->whereIn('slug', array_column($categories, 'slug'))
                ->get()
                ->getResultArray();
            $ids = array_column($categoryRows, 'id', 'slug');
            if (array_diff(array_column($categories, 'slug'), array_keys($ids))) {
                throw new RuntimeException('Kategori katalog contoh NOMAD belum lengkap.');
            }

            $products = [
                [
                    'category_id' => $ids['tas'],
                    'name' => 'Ransel Lintas 20L',
                    'slug' => 'ransel-lintas-20l',
                    'description' => 'Ransel roll-top 20 liter untuk perjalanan harian atau jalan santai di alam. Tali bahu berbantalan dan kompartemen lapang memudahkanmu membawa perlengkapan.',
                    'price' => 349000,
                    'stock' => 18,
                    'image' => 'demo-ransel.webp',
                ],
                [
                    'category_id' => $ids['botol'],
                    'name' => 'Botol Arus 650 ml',
                    'slug' => 'botol-arus-650ml',
                    'description' => 'Botol stainless steel berkapasitas 650 ml dengan tutup berpegangan. Ukuran ramping pas di kantong samping ransel.',
                    'price' => 159000,
                    'stock' => 26,
                    'image' => 'demo-botol.webp',
                ],
                [
                    'category_id' => $ids['aksesori'],
                    'name' => 'Topi Sore',
                    'slug' => 'topi-sore',
                    'description' => 'Topi lima panel yang ringan dengan tali belakang yang dapat disesuaikan. Warna terakota untuk menemani aktivitas harian.',
                    'price' => 119000,
                    'stock' => 13,
                    'image' => 'demo-topi.webp',
                ],
                [
                    'category_id' => $ids['aksesori'],
                    'name' => 'Pouch Jejak',
                    'slug' => 'pouch-jejak',
                    'description' => 'Pouch ripstop dengan ritsleting untuk menyimpan kabel, kunci, dan barang kecil agar mudah dijangkau.',
                    'price' => 89000,
                    'stock' => 32,
                    'image' => 'demo-pouch.webp',
                ],
            ];
            $this->db->table('products')->ignore(true)->insertBatch($products);

            if (!$this->db->transStatus() || !$this->db->transCommit()) {
                throw new RuntimeException('Katalog contoh NOMAD gagal disimpan.');
            }
        } catch (Throwable $error) {
            $this->db->transRollback();
            throw $error;
        }
    }
}
