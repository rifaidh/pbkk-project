<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>
<?php $values = session()->getFlashdata('form') ?? []; ?>
<div class="panel p-4 p-md-5 mx-auto" style="max-width: 480px">
    <h1 class="h-title h2 mb-4">Daftar</h1>
    <form action="<?= site_url('register') ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label" for="name">Nama lengkap</label>
            <input class="form-control" type="text" name="name" id="name"
                   value="<?= esc($values['name'] ?? '', 'attr') ?>" minlength="3" maxlength="100" autocomplete="name" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input class="form-control" type="email" name="email" id="email"
                   value="<?= esc($values['email'] ?? '', 'attr') ?>" maxlength="100" autocomplete="email" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="phone">Nomor telepon <span class="text-muted">(opsional)</span></label>
            <input class="form-control" type="tel" name="phone" id="phone"
                   value="<?= esc($values['phone'] ?? '', 'attr') ?>" maxlength="20" autocomplete="tel">
        </div>
        <div class="mb-3">
            <label class="form-label" for="address">Alamat <span class="text-muted">(opsional)</span></label>
            <textarea class="form-control" name="address" id="address" rows="2"
                      maxlength="500" autocomplete="street-address"><?= esc($values['address'] ?? '') ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <input class="form-control" type="password" name="password" id="password" minlength="8" maxlength="72"
                   autocomplete="new-password" aria-describedby="password-hint" required>
            <div id="password-hint" class="form-text">Minimal 8 karakter.</div>
        </div>
        <div class="mb-4">
            <label class="form-label" for="password_confirm">Konfirmasi password</label>
            <input class="form-control" type="password" name="password_confirm" id="password_confirm"
                   minlength="8" maxlength="72" autocomplete="new-password" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Daftar</button>
    </form>
    <p class="mt-3 mb-0 text-center">Sudah punya akun? <a href="<?= site_url('login') ?>">Masuk</a></p>
</div>
<?= $this->endSection() ?>
