<?= $this->extend('shop/layout') ?>
<?= $this->section('content') ?>
<div class="store-container inner-page invoice-page">
    <div class="page-heading"><h1>Invoice pesanan</h1><button type="button" class="btn btn-olive no-print" data-print><?= view('shared/icon', ['icon'=>'print']) ?> Cetak invoice</button></div>
    <article class="surface"><?= view('shared/order_details') ?></article>
    <?php if (session('role') !== 'customer'): ?><p class="notice mt-3 no-print">Simpan atau cetak invoice ini agar bisa diakses setelah sesi berakhir.</p><?php endif ?>
</div>
<?= $this->endSection() ?>

