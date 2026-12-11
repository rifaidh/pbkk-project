<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Dashboard::index', ['filter' => 'auth']);
$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::login');
$routes->post('logout', 'Auth::logout', ['filter' => 'auth']);

foreach (['mahasiswa' => 'Mahasiswa', 'dosen' => 'Dosen', 'mata-kuliah' => 'MataKuliah'] as $path => $controller) {
    $routes->get($path, $controller . '::index', ['filter' => 'auth']);
    $routes->get($path . '/tambah', $controller . '::newRecord', ['filter' => 'auth:admin']);
    $routes->post($path, $controller . '::create', ['filter' => 'auth:admin']);
    $routes->get($path . '/(:num)/edit', $controller . '::edit/$1', ['filter' => 'auth:admin']);
    $routes->post($path . '/(:num)/edit', $controller . '::update/$1', ['filter' => 'auth:admin']);
    $routes->post($path . '/(:num)/hapus', $controller . '::delete/$1', ['filter' => 'auth:admin']);
}

$routes->get('mahasiswa/(:num)/foto', 'Mahasiswa::photo/$1', ['filter' => 'auth']);
$routes->get('dosen/(:num)/foto', 'Dosen::photo/$1', ['filter' => 'auth']);
