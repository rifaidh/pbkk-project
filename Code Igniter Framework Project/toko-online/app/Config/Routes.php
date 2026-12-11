<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setAutoRoute(false);
$routes->get('/', 'Catalog::index');
$routes->get('produk/(:segment)', 'Catalog::show/$1');
$routes->get('keranjang', 'Cart::index');
$routes->post('keranjang/tambah/(:num)', 'Cart::add/$1');
$routes->post('keranjang/ubah/(:num)', 'Cart::update/$1');
$routes->post('keranjang/hapus/(:num)', 'Cart::remove/$1');
$routes->post('keranjang/kosongkan', 'Cart::clear');
$routes->get('checkout', 'Checkout::index');
$routes->post('checkout', 'Checkout::place');
$routes->get('invoice/(:segment)', 'Checkout::invoice/$1');
$routes->get('pesanan', 'Checkout::history', ['filter' => 'account']);
$routes->get('masuk', 'Auth::login');
$routes->post('masuk', 'Auth::authenticate');
$routes->get('daftar', 'Auth::register');
$routes->post('daftar', 'Auth::create');
$routes->post('keluar', 'Auth::logout');
$routes->get('admin/masuk', 'Auth::login/admin');
$routes->post('admin/masuk', 'Auth::authenticate/admin');

$routes->group('admin', ['filter' => 'admin'], static function (RouteCollection $routes): void {
    $routes->get('', 'Admin\Dashboard::index');
    $routes->get('produk', 'Admin\Products::index');
    $routes->get('produk/tambah', 'Admin\Products::create');
    $routes->post('produk/tambah', 'Admin\Products::store');
    $routes->get('produk/(:num)/edit', 'Admin\Products::edit/$1');
    $routes->post('produk/(:num)/edit', 'Admin\Products::update/$1');
    $routes->post('produk/(:num)/hapus', 'Admin\Products::delete/$1');
    $routes->get('pesanan', 'Admin\Orders::index');
    $routes->get('pesanan/(:num)', 'Admin\Orders::show/$1');
    $routes->post('pesanan/(:num)/status', 'Admin\Orders::update/$1');
});

