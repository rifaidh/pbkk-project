<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> | Admin NOMAD</title>
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap-sb-admin.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/shop.css') ?>">
    <script src="<?= base_url('assets/shop.js') ?>" defer></script>
</head>
<body class="admin-body">
<a class="visually-hidden-focusable" href="#main">Lewati ke konten</a>
<aside class="admin-sidebar">
    <?= view('shared/brand') ?>
    <nav aria-label="Navigasi admin">
        <a class="<?= trim(uri_string(), '/') === 'admin' ? 'is-active' : '' ?>" href="<?= site_url('admin') ?>"><?= view('shared/icon', ['icon'=>'grid']) ?> Dashboard</a>
        <a class="<?= str_starts_with(uri_string(), 'admin/produk') ? 'is-active' : '' ?>" href="<?= site_url('admin/produk') ?>"><?= view('shared/icon', ['icon'=>'box']) ?> Produk</a>
        <a class="<?= str_starts_with(uri_string(), 'admin/pesanan') ? 'is-active' : '' ?>" href="<?= site_url('admin/pesanan') ?>"><?= view('shared/icon', ['icon'=>'receipt']) ?> Pesanan</a>
    </nav>
</aside>
<div class="admin-workspace">
    <header class="admin-topbar">
        <span class="admin-label">Panel Admin</span>
        <div class="d-flex gap-3 align-items-center">
            <a href="<?= site_url('/') ?>">Lihat toko</a>
            <form method="post" action="<?= site_url('keluar') ?>"><?= csrf_field() ?><button class="btn btn-sm btn-border">Keluar</button></form>
        </div>
    </header>
    <main id="main" class="admin-main">
        <?= view('shared/flash') ?>
        <?= $this->renderSection('content') ?>
    </main>
</div>
</body>
</html>

