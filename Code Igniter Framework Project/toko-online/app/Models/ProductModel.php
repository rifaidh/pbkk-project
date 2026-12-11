<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $allowedFields = ['category_id', 'name', 'slug', 'description', 'price', 'stock', 'image', 'is_active'];

    public function catalog(string $keyword = '', string $category = ''): self
    {
        $this->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.is_active', 1);
        if ($keyword !== '') {
            $this->groupStart()->like('products.name', $keyword)->orLike('products.description', $keyword)->groupEnd();
        }
        if ($category !== '') {
            $this->where('categories.slug', $category);
        }
        return $this;
    }
}

