<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setAutoRoute(false);
$routes->get('/', 'HomeController::index');
$routes->get('about', 'HomeController::about');
$routes->get('contact', 'ContactController::index');
$routes->post('contact', 'ContactController::send');
$routes->get('catalog', 'ProductController::catalog');
$routes->get('product/(:num)', 'ProductController::detail/$1');
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::authenticate');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::store');
$routes->post('logout', 'AuthController::logout');
$routes->get('operator', 'Admin\OrderController::index', ['filter' => 'auth:operator']);
$routes->get('payment/proof/(:num)', 'OrderController::proof/$1', ['filter' => 'auth']);

$routes->group('', ['filter' => 'auth:customer'], static function ($routes) {
    $routes->get('cart', 'CartController::index');
    $routes->post('cart/add', 'CartController::add');
    $routes->post('cart/items/(:num)', 'CartController::update/$1');
    $routes->post('cart/items/(:num)/delete', 'CartController::remove/$1');
    $routes->get('checkout', 'CheckoutController::index');
    $routes->post('checkout', 'CheckoutController::store');
    $routes->get('orders', 'OrderController::index');
    $routes->get('orders/(:num)', 'OrderController::detail/$1');
    $routes->post('orders/(:num)/payment', 'OrderController::upload/$1');
    $routes->post('orders/(:num)/cancel', 'OrderController::cancel/$1');
});

$routes->group('admin', ['filter' => 'auth:admin', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('/', 'DashboardController::index');
    $routes->get('dashboard', 'DashboardController::index');
    $routes->get('reports', 'DashboardController::report');
    $routes->get('customers', 'DashboardController::customers');
    $routes->get('messages', 'ContactController::index');
    $routes->get('messages/(:num)', 'ContactController::detail/$1');
    $routes->post('orders/(:num)/verify', 'OrderController::verify/$1');
});

$routes->group('admin', ['filter' => 'auth:admin,operator', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    foreach (['categories' => 'CategoryController', 'products' => 'ProductController'] as $resource => $controller) {
        $routes->get($resource, "$controller::index");
        $routes->get("$resource/create", "$controller::create");
        $routes->post($resource, "$controller::store");
        $routes->get("$resource/(:num)/edit", "$controller::edit/$1");
        $routes->post("$resource/(:num)", "$controller::update/$1");
        $routes->post("$resource/(:num)/delete", "$controller::remove/$1");
        $routes->post("$resource/store", "$controller::store");
        $routes->get("$resource/edit/(:num)", "$controller::edit/$1");
        $routes->post("$resource/update/(:num)", "$controller::update/$1");
        $routes->post("$resource/delete/(:num)", "$controller::remove/$1");
    }
    $routes->post('products/(:num)/images/(:num)/primary', 'ProductController::primaryImage/$1/$2');
    $routes->post('products/(:num)/images/(:num)/delete', 'ProductController::removeImage/$1/$2');
    $routes->get('orders', 'OrderController::index');
    $routes->get('orders/(:num)', 'OrderController::detail/$1');
    $routes->post('orders/(:num)/shipment', 'OrderController::shipment/$1');
});
