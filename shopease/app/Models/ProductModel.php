<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $allowedFields = ['category_id', 'name', 'slug', 'description', 'price', 'stock', 'image', 'status'];
    protected $useTimestamps = true;
    protected $beforeInsert = ['makeSlug'];

    protected function makeSlug(array $event): array
    {
        helper('url');
        $name = trim(mb_substr(mb_url_title($event['data']['name'], '-', true), 0, 160), '-');
        $event['data']['slug'] = ($name ?: 'produk') . '-' . bin2hex(random_bytes(8));
        return $event;
    }

    public function withCategory(): self
    {
        return $this->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id');
    }
}
