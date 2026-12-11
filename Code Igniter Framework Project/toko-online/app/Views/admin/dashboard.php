<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<h1>Ringkasan toko</h1>
<div class="dashboard-metrics">
    <section class="surface metric"><span>Omzet pesanan selesai</span><strong><?= rupiah($revenue) ?></strong></section>
    <section class="surface metric"><span>Pesanan masuk</span><strong><?= number_format($orderCount, 0, ',', '.') ?></strong></section>
    <section class="surface metric"><span>Produk aktif</span><strong><?= number_format($productCount, 0, ',', '.') ?></strong></section>
</div>
<section class="surface">
    <div class="page-heading"><h2>Pesanan terbaru</h2><a href="<?= site_url('admin/pesanan') ?>">Lihat semua</a></div>
    <?= view('admin/order_table', ['orders' => $recent]) ?>
</section>
<?= $this->endSection() ?>

