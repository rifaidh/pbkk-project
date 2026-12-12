<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use LogicException;

class CompleteProductManagement extends Migration
{
    public function up()
    {
        $this->db->query('ALTER TABLE categories ADD COLUMN IF NOT EXISTS updated_at DATETIME NULL');
        $this->db->query('ALTER TABLE products ADD COLUMN IF NOT EXISTS slug VARCHAR(180) NULL,
            ADD COLUMN IF NOT EXISTS updated_at DATETIME NULL');
        $this->db->query("UPDATE products SET slug = CONCAT('produk-', id) WHERE slug IS NULL OR slug = ''");
        $this->db->query('ALTER TABLE products MODIFY slug VARCHAR(180) NOT NULL');
        $this->db->query('CREATE UNIQUE INDEX IF NOT EXISTS idx_shopease_product_slug ON products (slug)');
        $this->db->query('CREATE TABLE IF NOT EXISTS product_images (
            id INT AUTO_INCREMENT PRIMARY KEY, product_id INT NOT NULL, image VARCHAR(255) NOT NULL,
            is_primary TINYINT(1) NOT NULL DEFAULT 0, created_at DATETIME NULL,
            UNIQUE KEY idx_shopease_product_image (product_id, image),
            CONSTRAINT fk_shopease_product_image FOREIGN KEY (product_id) REFERENCES products(id)
            ON UPDATE CASCADE ON DELETE CASCADE
        ) ENGINE=InnoDB');
        $this->db->query("INSERT INTO product_images (product_id, image, is_primary, created_at)
            SELECT p.id, p.image, 1, p.created_at FROM products p
            WHERE p.image IS NOT NULL AND p.image <> ''
            AND NOT EXISTS (SELECT 1 FROM product_images i WHERE i.product_id = p.id)");
    }

    public function down()
    {
        throw new LogicException('Migrasi ini dapat menyimpan data gambar yang baru. Pulihkan database dari backup jika diperlukan.');
    }
}
