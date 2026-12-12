<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>
<h1 class="h-title mb-4"><?= esc($title) ?></h1>
<?php if ($staff): ?>
<form class="panel p-3 mb-4 row g-2 mx-0 align-items-end" action="<?= site_url('admin/orders') ?>" method="get">
    <div class="col-md"><label for="q" class="form-label">Nomor pesanan</label><input class="form-control" name="q" id="q" value="<?= esc($search, 'attr') ?>"></div>
    <div class="col-md-4"><label for="status" class="form-label">Status pesanan</label><select class="form-select" name="status" id="status">
        <option value="">Semua status</option>
        <?php foreach (\App\Models\OrderModel::STATUSES as $value => $label): ?>
            <option value="<?= $value ?>" <?= $status === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
        <?php endforeach ?>
    </select></div>
    <div class="col-md-auto"><button class="btn btn-primary">Terapkan</button></div>
</form>
<?php endif ?>
<?php if (!$orders): ?><div class="panel p-4">Belum ada pesanan.</div><?php else: ?>
<div class="panel table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th>Pesanan</th><?php if ($staff): ?><th>Pelanggan</th><?php endif ?><th>Tanggal</th><th>Total</th><th>Status pesanan</th><th>Pembayaran</th></tr></thead>
        <tbody><?php foreach ($orders as $order): ?>
            <tr>
                <td><a href="<?= site_url(($staff ? 'admin/orders/' : 'orders/') . $order['id']) ?>"><?= esc($order['order_number']) ?></a></td>
                <?php if ($staff): ?><td><?= esc($order['customer_name']) ?></td><?php endif ?>
                <td><?= esc(substr((string) $order['created_at'], 0, 10)) ?></td>
                <td><?= rupiah($order['total']) ?></td>
                <td><?= esc(order_label($order['order_status'])) ?></td>
                <td><?= esc(payment_label($order['payment_status'])) ?></td>
            </tr>
        <?php endforeach ?></tbody>
    </table>
</div>
<?php endif ?>
<div class="mt-4"><?= $pager->only(['q', 'status'])->links('default', 'bootstrap') ?></div>
<?= $this->endSection() ?>
