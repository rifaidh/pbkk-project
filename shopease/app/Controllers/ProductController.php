<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductImageModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductController extends BaseController
{
    public function catalog()
    {
        $query = $this->request->getGet(['q', 'category', 'sort']);
        $search = trim(mb_substr((string) ($query['q'] ?? ''), 0, 100));
        $category = (int) ($query['category'] ?? 0);
        $sort = $query['sort'] ?? '';
        $product = (new ProductModel())->withCategory()->where('products.status', 'active');
        if ($search !== '') {
            $product->like('products.name', $search);
        }
        if ($category > 0) {
            $product->where('products.category_id', $category);
        }
        $sort === 'price_low' || $sort === 'price_high'
            ? $product->orderBy('products.price', $sort === 'price_low' ? 'ASC' : 'DESC')
            : $product->orderBy('products.created_at', 'DESC');
        $products = $product->orderBy('products.id', 'DESC')->paginate(8);
        return view('frontend/catalog', [
            'title' => 'Katalog', 'products' => $products, 'pager' => $product->pager,
            'categories' => (new CategoryModel())->orderBy('name')->findAll(),
            'search' => $search, 'category' => $category, 'sort' => $sort,
        ]);
    }

    public function detail(int $id)
    {
        $product = (new ProductModel())->withCategory()->where('products.status', 'active')->find($id);
        if (!$product) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('frontend/product', [
            'title' => $product['name'], 'product' => $product,
            'images' => (new ProductImageModel())->forProduct($id),
        ]);
    }
}
