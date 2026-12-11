<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · Sisma Akademik</title>
    <link rel="stylesheet" href="<?= esc(base_url('assets/sb-admin/styles.css'), 'attr') ?>">
    <link rel="stylesheet" href="<?= esc(base_url('assets/sisma.css'), 'attr') ?>">
</head>
<body class="login-body">
<main class="login-shell">
    <section class="login-visual" aria-label="Sisma Akademik">
        <div class="login-brand"><span class="brand-mark"><?= academic_icon('brand') ?></span><span>Sisma <strong>Akademik</strong></span></div>
        <div class="login-intro">
            <h1>Sistem Informasi Akademik</h1>
            <p>Akses data mahasiswa, dosen, dan mata kuliah dalam satu aplikasi.</p>
        </div>
        <div class="hero-art" aria-hidden="true"><div class="hero-orbit orbit-outer"></div><div class="hero-orbit orbit-inner"></div><div class="hero-emblem"><?= academic_icon('brand') ?></div></div>
    </section>
    <section class="login-panel" aria-labelledby="login-heading">
        <div class="login-content">
            <span class="login-lock"><?= academic_icon('lock') ?></span>
            <h2 id="login-heading">Masuk ke akun</h2>
            <p>Gunakan email dan kata sandi akun akademikmu.</p>
            <?= view('partials/flash') ?>
            <form action="<?= esc(site_url('login'), 'attr') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input id="email" name="email" type="email" class="form-control" autocomplete="username" maxlength="150"
                           value="<?= esc(session()->getFlashdata('email') ?? '', 'attr') ?>" placeholder="nama@kampus.ac.id" required>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="password">Kata sandi</label>
                    <input id="password" name="password" type="password" class="form-control" autocomplete="current-password" required>
                </div>
                <button class="btn btn-primary w-100" type="submit">Masuk <?= academic_icon('arrow') ?></button>
            </form>
        </div>
    </section>
</main>
</body>
</html>
