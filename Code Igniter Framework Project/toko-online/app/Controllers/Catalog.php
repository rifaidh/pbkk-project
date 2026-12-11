<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Catalog extends BaseController
{
    public function index(): string
    {
        $keyword = $this->queryText('q');
        $category = $this->queryText('kategori');
        $products = (new ProductModel())->catalog($keyword, $category)->orderBy('products.id');
        return view('shop/catalog', [
            'title' => 'Katalog',
            'keyword' => $keyword,
            'category' => $category,
            'categories' => (new CategoryModel())->orderBy('id')->findAll(),
            'products' => $products->paginate(8),
            'pager' => $products->pager,
        ]);
    }

    public function show(string $slug): string
    {
        $product = (new ProductModel())->catalog()->where('products.slug', $slug)->first();
        if (!$product) {
            throw PageNotFoundException::forPageNotFound();
        }
        return view('shop/product', ['title' => $product['name'], 'product' => $product]);
    }
}

