<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>
<h1 class="h-title mb-4">Laporan penjualan</h1>
<form method="get" action="<?= site_url('admin/reports') ?>" class="panel row g-3 align-items-end p-3 mb-4 mx-0">
    <div class="col-6 col-md"><label class="form-label" for="start">Dari tanggal</label><input class="form-control" type="date" name="start" id="start" value="<?= esc($start, 'attr') ?>" required></div>
    <div class="col-6 col-md"><label class="form-label" for="end">Sampai tanggal</label><input class="form-control" type="date" name="end" id="end" value="<?= esc($end, 'attr') ?>" required></div>
    <div class="col-md"><label class="form-label" for="status">Status pesanan</label>
        <select class="form-select" name="status" id="status">
            <option value="">Penjualan terverifikasi</option>
            <?php foreach (\App\Models\OrderModel::STATUSES as $value => $label): ?><option value="<?= $value ?>" <?= $value === $status ? 'selected' : '' ?>><?= esc($label) ?></option><?php endforeach ?>
        </select>
    </div>
    <div class="col-md-auto"><button class="btn btn-primary">Tampilkan</button></div>
</form>
<div class="row g-4">
    <div class="col-lg-8"><?= view('admin/sales_chart', ['daily' => $daily, 'heading' => 'Rekap harian']) ?></div>
    <div class="col-lg-4"><section class="panel p-3">
        <h2 class="h5">Produk terlaris</h2>
        <?php if (!$top): ?><p class="mb-0 text-muted">Belum ada data pada periode ini.</p><?php endif ?>
        <?php foreach ($top as $row): ?><div class="d-flex justify-content-between border-bottom py-2">
            <span><?= esc($row['product_name']) ?></span><strong><?= (int) $row['units'] ?></strong>
        </div><?php endforeach ?>
    </section></div>
</div>
<?= $this->endSection() ?>
