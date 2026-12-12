<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductImageModel extends Model
{
    protected $table = 'product_images';
    protected $allowedFields = ['product_id', 'image', 'is_primary'];
    protected $useTimestamps = true;
    protected $updatedField = '';

    public function forProduct(int $id): array
    {
        return $this->where('product_id', $id)->orderBy('is_primary', 'DESC')->orderBy('id', 'ASC')->findAll();
    }
}
