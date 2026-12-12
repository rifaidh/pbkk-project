<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class HomeController extends BaseController
{
    public function index()
    {
        return view('frontend/home', [
            'title' => 'Beranda',
            'categories' => (new CategoryModel())->orderBy('name')->findAll(),
            'products' => (new ProductModel())->withCategory()->where('products.status', 'active')
                ->orderBy('products.image IS NULL', 'ASC', false)->orderBy('products.id', 'DESC')->findAll(4),
        ]);
    }

    public function about()
    {
        return view('frontend/about', ['title' => 'Tentang ShopEase']);
    }
}
