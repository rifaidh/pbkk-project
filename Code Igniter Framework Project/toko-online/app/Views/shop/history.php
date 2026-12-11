<?= $this->extend('shop/layout') ?>
<?= $this->section('content') ?>
<div class="store-container inner-page">
    <h1>Riwayat pesanan</h1>
    <?php if ($orders === []): ?>
        <div class="surface empty-state"><h2>Belum ada pesanan</h2><a href="<?= site_url('/') ?>#katalog" class="btn btn-olive">Jelajahi katalog</a></div>
    <?php else: ?>
        <div class="surface table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Invoice</th><th>Tanggal</th><th>Status</th><th class="text-end">Total</th></tr></thead>
                <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr><td><a href="<?= site_url('invoice/' . $order['invoice']) ?>"><?= esc($order['invoice']) ?></a></td><td><?= esc(date('d/m/Y', strtotime($order['created_at']))) ?></td><td><span class="badge <?= status_class($order['status']) ?>"><?= esc($order['status']) ?></span></td><td class="text-end"><?= rupiah($order['total']) ?></td></tr>
                <?php endforeach ?>
                </tbody>
            </table>
            <?= $pager->links() ?>
        </div>
    <?php endif ?>
</div>
<?= $this->endSection() ?>

