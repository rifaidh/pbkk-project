<?= $this->extend('shop/layout') ?>
<?= $this->section('content') ?>
<?php $register = $mode === 'register'; $admin = $mode === 'admin'; ?>
<div class="store-container inner-page">
    <div class="auth-wrapper surface">
        <h1><?= esc($title) ?></h1>
        <form method="post" action="<?= site_url($register ? 'daftar' : ($admin ? 'admin/masuk' : 'masuk')) ?>">
            <?= csrf_field() ?>
            <?php if ($register): ?>
                <label class="form-label" for="name">Nama lengkap</label>
                <input id="name" name="name" class="form-control mb-3" value="<?= esc(session('name') ?? '', 'attr') ?>" maxlength="100" autocomplete="name" required>
            <?php endif ?>
            <label class="form-label" for="email">Email</label>
            <input id="email" class="form-control mb-3" type="email" name="email" value="<?= esc(session('email') ?? '', 'attr') ?>" maxlength="190" autocomplete="username" required>
            <label class="form-label" for="password">Kata sandi</label>
            <input id="password" class="form-control mb-3" type="password" name="password" <?= $register ? 'minlength="8"' : '' ?> maxlength="72" autocomplete="<?= $register ? 'new-password' : 'current-password' ?>" required>
            <button class="btn btn-olive w-100 justify-content-center"><?= $register ? 'Buat akun' : 'Masuk' ?></button>
        </form>
        <?php if (!$admin): ?>
            <p class="mt-3 mb-0"><?= $register ? 'Sudah punya akun?' : 'Belum punya akun?' ?> <a href="<?= site_url($register ? 'masuk' : 'daftar') ?>"><?= $register ? 'Masuk' : 'Daftar akun' ?></a></p>
        <?php endif ?>
    </div>
</div>
<?= $this->endSection() ?>

