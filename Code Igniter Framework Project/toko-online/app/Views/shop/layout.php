<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title === 'Katalog' ? 'NOMAD' : esc($title) . ' | NOMAD' ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap-sb-admin.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/shop.css') ?>">
    <script src="<?= base_url('assets/shop.js') ?>" defer></script>
</head>
<body>
<a class="visually-hidden-focusable" href="#main">Lewati ke konten</a>
<header class="site-header">
    <div class="store-container site-nav">
        <?= view('shared/brand') ?>
        <nav class="main-links" aria-label="Menu utama">
            <a href="<?= site_url('/') ?>">Katalog</a>
            <?php if (session('role') === 'customer'): ?>
                <a href="<?= site_url('pesanan') ?>">Pesanan saya</a>
            <?php endif ?>
        </nav>
        <div class="nav-actions">
            <?php if (session('user_id')): ?>
                <?php if (session('role') === 'admin'): ?><a href="<?= site_url('admin') ?>">Admin</a><?php endif ?>
                <form method="post" action="<?= site_url('keluar') ?>"><?= csrf_field() ?><button class="bare-button" type="submit">Keluar</button></form>
            <?php else: ?>
                <a href="<?= site_url('masuk') ?>">Masuk</a>
            <?php endif ?>
            <a class="cart-link" href="<?= site_url('keranjang') ?>" aria-label="Keranjang"><?= view('shared/icon', ['icon'=>'bag']) ?> <span class="cart-label">Keranjang</span><span class="cart-count" id="cart-count"><?= (new \App\Libraries\ShopCart())->count() ?></span></a>
        </div>
    </div>
</header>
<main id="main">
    <div class="store-container"><?= view('shared/flash') ?></div>
    <?= $this->renderSection('content') ?>
</main>
<div class="cart-toast" id="cart-toast" role="status" aria-live="polite"></div>
<footer class="site-footer">
    <div class="store-container footer-inner">
        <?= view('shared/brand') ?>
        <nav aria-label="Tautan footer"><a href="<?= site_url('/') ?>">Katalog</a><a href="<?= site_url('keranjang') ?>">Keranjang</a><a href="<?= site_url('admin/masuk') ?>">Panel admin</a></nav>
    </div>
</footer>
</body>
</html>

