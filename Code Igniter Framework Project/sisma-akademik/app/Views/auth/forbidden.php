<?= $this->extend('layouts/sb_admin') ?>
<?= $this->section('content') ?>
<section class="app-card forbidden-panel">
    <span class="login-lock"><?= academic_icon('lock') ?></span>
    <h1>Akses ditolak</h1>
    <p>Hanya administrator yang dapat menambah, mengubah, atau menghapus data akademik.</p>
    <a class="btn btn-primary" href="<?= esc(site_url('/'), 'attr') ?>">Kembali ke dashboard</a>
</section>
<?= $this->endSection() ?>
