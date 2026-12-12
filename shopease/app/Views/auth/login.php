<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>
<?php $values = session()->getFlashdata('form') ?? []; ?>
<div class="panel p-4 p-md-5 mx-auto" style="max-width: 480px">
    <h1 class="h-title h2 mb-4">Masuk</h1>
    <form action="<?= site_url('login') ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input class="form-control" type="email" name="email" id="email"
                   value="<?= esc($values['email'] ?? '', 'attr') ?>" maxlength="100" autocomplete="username" required>
        </div>
        <div class="mb-4">
            <label class="form-label" for="password">Password</label>
            <input class="form-control" type="password" name="password" id="password" autocomplete="current-password" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Masuk</button>
    </form>
    <p class="mt-3 mb-0 text-center">Belum punya akun? <a href="<?= site_url('register') ?>">Daftar</a></p>
</div>
<?= $this->endSection() ?>
