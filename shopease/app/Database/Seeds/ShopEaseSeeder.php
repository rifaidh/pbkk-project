<?php

namespace App\Database\Seeds;

use App\Models\ProductImageModel;
use App\Models\ProductModel;
use CodeIgniter\Database\Seeder;
use RuntimeException;

class ShopEaseSeeder extends Seeder
{
    public function run()
    {
        $groups = [
            'elektronik' => ['Elektronik', [
                ['Wireless Headphone', 'Headphone Bluetooth', 299000, 20],
                ['Speaker Mini', 'Speaker portabel untuk meja dan perjalanan.', 219000, 12],
                ['Mouse Nirkabel', 'Mouse ringkas dengan penerima USB.', 129000, 18],
                ['Keyboard Compact', 'Keyboard ringkas untuk meja kerja.', 299000, 14],
                ['Power Bank', 'Daya cadangan untuk ponsel saat bepergian.', 249000, 21],
            ]],
            'fashion' => ['Fashion', [
                ['Sneakers Casual', 'Sepatu kasual untuk kegiatan sehari-hari.', 350000, 15],
                ['Topi Kanvas Olive', 'Topi kanvas dengan tali pengatur ukuran.', 99000, 20, 'demo-topi.webp'],
                ['Kaos Katun', 'Kaos katun berpotongan reguler.', 119000, 25],
                ['Jaket Ringan', 'Jaket dengan ritsleting dan dua saku.', 279000, 10],
                ['Celana Chino', 'Celana potongan lurus dengan saku samping.', 239000, 15],
            ]],
            'aksesoris' => ['Aksesoris', [
                ['Smart Watch', 'Jam tangan digital', 450000, 10],
                ['Ransel Rolltop', 'Ransel harian dengan penutup rolltop.', 329000, 15, 'demo-ransel.webp'],
                ['Pouch Organizer', 'Pouch untuk menyimpan aksesori kecil.', 89000, 22, 'demo-pouch.webp'],
                ['Botol Minum', 'Botol minum yang bisa dipakai ulang.', 109000, 20, 'demo-botol.webp'],
                ['Dompet Kartu', 'Dompet ramping untuk kartu dan uang tunai.', 79000, 17],
            ]],
        ];

        foreach ($groups as $slug => [$name, $products]) {
            $category = $this->db->table('categories');
            $row = $category->where('slug', $slug)->get()->getRowArray();
            if ($row === null) {
                $category->insert(['slug' => $slug, 'name' => $name]);
                $categoryId = $this->db->insertID();
            } else {
                $categoryId = $row['id'];
            }

            $catalog = new ProductModel($this->db);
            foreach ($products as $product) {
                [$title, $description, $price, $stock] = $product;
                if ($catalog->where('category_id', $categoryId)->where('name', $title)->countAllResults() === 0) {
                    $image = $product[4] ?? null;
                    $this->db->transStart();
                    $id = $catalog->insert([
                        'category_id' => $categoryId, 'name' => $title, 'description' => $description,
                        'price' => $price, 'stock' => $stock, 'image' => $image, 'status' => 'active',
                    ]);
                    if ($id && $image !== null) {
                        (new ProductImageModel($this->db))->insert([
                            'product_id' => $id, 'image' => $image, 'is_primary' => 1,
                        ]);
                    }
                    if (!$this->db->transComplete() || !$id) {
                        throw new RuntimeException('Produk demo gagal disimpan.');
                    }
                }
            }
        }

        if (ENVIRONMENT === 'production') {
            return;
        }
        $users = $this->db->table('users');
        foreach ([
            ['Admin Demo', 'admin@shopease.test', 'admin'],
            ['Operator Demo', 'operator@shopease.test', 'operator'],
            ['Customer Satu', 'customer1@shopease.test', 'customer'],
            ['Customer Dua', 'customer2@shopease.test', 'customer'],
        ] as [$name, $email, $role]) {
            if ($users->where('email', $email)->countAllResults() === 0) {
                $users->insert([
                    'name' => $name, 'email' => $email, 'role' => $role,
                    'password' => password_hash('ShopEaseDemo2026!', PASSWORD_DEFAULT),
                ]);
            }
        }
    }
}
