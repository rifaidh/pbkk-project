<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> | ShopEase</title>
    <link rel="stylesheet" href="<?= esc(base_url('assets/bootstrap.css'), 'attr') ?>">
    <link rel="stylesheet" href="<?= esc(base_url('assets/shop.css'), 'attr') ?>">
</head>
<body class="<?= !empty($staff) ? 'staff-shell' : 'store-shell' ?>">
<?php $role = session('role'); ?>
<header class="site-header">
    <nav class="container site-nav py-3" aria-label="Navigasi utama">
        <a class="brand" href="<?= site_url(!empty($staff) ? ($role === 'admin' ? 'admin/dashboard' : 'admin/orders') : '/') ?>">
            <span class="brand-mark" aria-hidden="true">S</span> ShopEase
        </a>
        <div class="d-flex flex-wrap align-items-center gap-3 ms-md-auto">
        <?php if (!empty($staff)): ?>
            <?php if ($role === 'admin'): ?>
                <a href="<?= site_url('admin/dashboard') ?>">Dashboard</a>
            <?php endif ?>
            <?php if (in_array($role, ['admin', 'operator'], true)): ?>
                <a href="<?= site_url('admin/categories') ?>">Kategori</a>
                <a href="<?= site_url('admin/products') ?>">Produk</a>
            <?php endif ?>
            <?php if ($role === 'admin'): ?>
                <a href="<?= site_url('admin/customers') ?>">Pelanggan</a>
                <a href="<?= site_url('admin/reports') ?>">Laporan</a>
                <a href="<?= site_url('admin/messages') ?>">Pesan masuk</a>
            <?php endif ?>
            <a href="<?= site_url('admin/orders') ?>">Pesanan</a>
            <a href="<?= site_url('catalog') ?>">Lihat toko</a>
        <?php else: ?>
            <a href="<?= site_url('catalog') ?>">Katalog</a>
            <a href="<?= site_url('about') ?>">Tentang</a>
            <a href="<?= site_url('contact') ?>">Kontak</a>
            <?php if ($role === 'customer'): ?>
                <a href="<?= site_url('cart') ?>">Keranjang</a>
                <a href="<?= site_url('orders') ?>">Pesanan saya</a>
            <?php elseif ($role): ?>
                <a href="<?= site_url($role === 'admin' ? 'admin/dashboard' : 'admin/orders') ?>">Panel toko</a>
            <?php endif ?>
        <?php endif ?>
        <?php if ($role): ?>
            <form class="m-0" method="post" action="<?= site_url('logout') ?>">
                <?= csrf_field() ?>
                <button class="btn btn-sm btn-outline-secondary">Keluar</button>
            </form>
        <?php else: ?>
            <a class="btn btn-primary btn-sm px-3" href="<?= site_url('login') ?>">Masuk</a>
        <?php endif ?>
        </div>
    </nav>
</header>
<main class="container py-4 py-md-5">
    <?php if ($message = session()->getFlashdata('success')): ?>
        <div class="alert alert-success" role="status"><?= esc($message) ?></div>
    <?php endif ?>
    <?php if ($message = session()->getFlashdata('error')): ?>
        <div class="alert alert-danger" role="alert"><?= esc($message) ?></div>
    <?php endif ?>
    <?php if ($errors = session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger" role="alert"><ul class="mb-0">
            <?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach ?>
        </ul></div>
    <?php endif ?>
    <?= $this->renderSection('content') ?>
</main>
<footer class="site-footer mt-auto">
    <div class="container d-flex flex-wrap justify-content-between gap-3 py-4">
        <strong>ShopEase</strong>
        <div class="d-flex gap-4"><a href="<?= site_url('about') ?>">Tentang</a><a href="<?= site_url('contact') ?>">Kontak</a></div>
    </div>
</footer>
</body>
</html>
