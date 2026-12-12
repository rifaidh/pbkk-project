<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap gap-3 justify-content-between align-items-center mb-4">
    <h1 class="h-title mb-0">Dashboard</h1><a class="btn btn-primary" href="<?= site_url('admin/reports') ?>">Laporan penjualan</a>
</div>
<div class="row row-cols-2 row-cols-lg-3 g-3 mb-4">
    <?php foreach ($stats as $label => $value): ?><div class="col"><div class="panel p-3 h-100">
        <div class="text-muted"><?= esc($label) ?></div><div class="fs-4 fw-bold"><?= $label === 'Penjualan' ? rupiah($value) : number_format($value, 0, ',', '.') ?></div>
    </div></div><?php endforeach ?>
</div>
<div class="row g-4 mb-4">
    <div class="col-lg-8"><?= view('admin/sales_chart', ['daily' => $daily, 'heading' => 'Penjualan 7 hari terakhir']) ?></div>
    <section class="col-lg-4"><div class="panel p-3 h-100">
        <h2 class="h5">Status pesanan</h2>
        <?php if (!$distribution): ?><p class="text-muted mb-0">Belum ada pesanan.</p><?php endif ?>
        <?php foreach ($distribution as $row): ?><div class="d-flex justify-content-between border-bottom py-2">
            <span><?= esc(order_label($row['order_status'])) ?></span><strong><?= (int) $row['count'] ?></strong>
        </div><?php endforeach ?>
    </div></section>
</div>
<section class="panel overflow-hidden">
    <h2 class="h5 px-3 pt-3">Pesanan terbaru</h2>
    <div class="table-responsive"><table class="table mb-0">
        <thead><tr><th>Pesanan</th><th>Tanggal</th><th>Jumlah</th><th>Status</th></tr></thead>
        <tbody>
        <?php if (!$recent): ?><tr><td colspan="4">Belum ada pesanan.</td></tr><?php endif ?>
        <?php foreach ($recent as $order): ?><tr>
            <td><a href="<?= site_url('admin/orders/' . $order['id']) ?>"><?= esc($order['order_number']) ?></a></td>
            <td><?= esc($order['created_at']) ?></td><td><?= rupiah($order['total']) ?></td><td><?= esc(order_label($order['order_status'])) ?></td>
        </tr><?php endforeach ?>
        </tbody>
    </table></div>
</section>
<?= $this->endSection() ?>
