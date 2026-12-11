<?php
$user = session()->get('user');
$navigation = [
    'dashboard' => ['url' => '/', 'label' => 'Dashboard', 'icon' => 'dashboard'],
    'mahasiswa' => ['url' => 'mahasiswa', 'label' => 'Mahasiswa', 'icon' => 'people'],
    'dosen' => ['url' => 'dosen', 'label' => 'Dosen', 'icon' => 'person'],
    'mata-kuliah' => ['url' => 'mata-kuliah', 'label' => 'Mata Kuliah', 'icon' => 'book'],
];
$activeMenu = $navigation[$active ?? ''] ?? null;
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Akademik') ?> · Sisma Akademik</title>
    <link rel="stylesheet" href="<?= esc(base_url('assets/sb-admin/styles.css'), 'attr') ?>">
    <link rel="stylesheet" href="<?= esc(base_url('assets/sisma.css'), 'attr') ?>">
    <script defer src="<?= esc(base_url('assets/sb-admin/scripts.js'), 'attr') ?>"></script>
    <script defer src="<?= esc(base_url('assets/sisma.js'), 'attr') ?>"></script>
</head>
<body class="sb-nav-fixed app-body">
<a class="visually-hidden-focusable skip-link" href="#main">Lewati ke konten</a>
<nav class="sb-topnav navbar navbar-expand" aria-label="Navigasi atas">
    <a class="navbar-brand app-brand" href="<?= esc(site_url('/'), 'attr') ?>">
        <span class="brand-mark"><?= academic_icon('brand') ?></span>
        <span>Sisma <strong>Akademik</strong></span>
    </a>
    <button class="btn top-toggle" type="button" id="sidebarToggle" aria-controls="academicSidebar" aria-label="Buka atau tutup menu">
        <?= academic_icon('menu') ?>
    </button>
    <div class="top-trail d-none d-sm-flex align-items-center gap-2">
        <span>Akademik</span><span aria-hidden="true">/</span><strong><?= esc($activeMenu['label'] ?? $title ?? 'Akses') ?></strong>
    </div>
    <form class="ms-auto top-logout" method="post" action="<?= esc(site_url('logout'), 'attr') ?>">
        <?= csrf_field() ?>
        <button type="submit" class="btn logout-button" aria-label="Keluar">
            <?= academic_icon('logout') ?> <span class="d-none d-sm-inline">Keluar</span>
        </button>
    </form>
</nav>
<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <nav id="academicSidebar" class="sb-sidenav side-nav" aria-label="Navigasi utama">
            <div class="sb-sidenav-menu side-menu">
                <div class="nav">
                    <a class="nav-link side-link <?= ($active ?? '') === 'dashboard' ? 'active' : '' ?>"
                       href="<?= esc(site_url('/'), 'attr') ?>" <?= ($active ?? '') === 'dashboard' ? 'aria-current="page"' : '' ?>>
                        <?= academic_icon('dashboard') ?><span>Dashboard</span>
                    </a>
                    <div class="side-heading">Data Akademik</div>
                    <?php foreach (array_slice($navigation, 1, null, true) as $key => $item): ?>
                        <a class="nav-link side-link <?= ($active ?? '') === $key ? 'active' : '' ?>"
                           href="<?= esc(site_url($item['url']), 'attr') ?>" <?= ($active ?? '') === $key ? 'aria-current="page"' : '' ?>>
                            <?= academic_icon($item['icon']) ?><span><?= esc($item['label']) ?></span>
                        </a>
                    <?php endforeach ?>
                </div>
            </div>
            <div class="side-account">
                <span class="account-avatar" aria-hidden="true"><?= esc(academic_initials($user['nama'])) ?></span>
                <div class="overflow-hidden">
                    <div class="account-name text-truncate"><?= esc($user['nama']) ?></div>
                    <div class="account-role"><?= $user['role'] === 'admin' ? 'Administrator' : 'Staf' ?></div>
                </div>
            </div>
        </nav>
    </div>
    <div id="layoutSidenav_content">
        <main id="main" class="app-main">
            <?= $this->include('partials/flash') ?>
            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>
</body>
</html>
